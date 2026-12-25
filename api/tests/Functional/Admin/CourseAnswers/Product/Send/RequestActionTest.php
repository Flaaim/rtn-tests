<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\Send;

use App\SharedDomain\Filesystem\FileSystemPathInterface;
use App\SharedDomain\Filesystem\InMemoryFileSystemPath;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Tests\Functional\FixturesLoader;
use Tests\Functional\Json;
use Tests\Functional\OAuthTokenTrait;

/**
 * @internal
 * @coversNothing
 */
final class RequestActionTest extends WebTestCase
{
    use OAuthTokenTrait;
    private readonly KernelBrowser $client;
    private readonly FileSystemPathInterface $fileSystemPath;
    private readonly ContainerInterface $container;
    private string $adminToken;
    private string $userToken;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = self::createClient();
        $this->client->disableReboot();

        $this->container = $this->client->getContainer();

        $this->fileSystemPath = InMemoryFileSystemPath::createReal();

        $fixturesLoader = new FixturesLoader($this->container);
        $fixturesLoader->loadFixtures([RequestFixture::class]);

        $this->adminToken = $this->getAccessToken(
            $this->client,
            RequestFixture::ADMIN_EMAIL,
            RequestFixture::ADMIN_PASSWORD,
        );

        $this->userToken = $this->getAccessToken(
            $this->client,
            RequestFixture::USER_EMAIL,
            RequestFixture::USER_PASSWORD,
        );
    }

    protected function tearDown(): void
    {
        $this->fileSystemPath->clear();
        parent::tearDown();
    }

    public function testUnauthenticatedReturns401(): void
    {
        $this->client->jsonRequest('POST', '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/send');

        self::assertEquals(401, $this->client->getResponse()->getStatusCode());
    }

    public function testForbiddenForRegularUser(): void
    {
        $this->client->jsonRequest(
            'POST',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/send',
            [],
            $this->authHeaders($this->userToken)
        );

        self::assertEquals(403, $this->client->getResponse()->getStatusCode());
    }

    public function testNotFound(): void
    {
        $this->client->jsonRequest(
            'POST',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_NOT_FOUND_ID . '/send',
            [],
            $this->authHeaders($this->adminToken)
        );

        self::assertEquals(409, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['message' => 'Product not found.'], $data);
    }

    public function testInvalid(): void
    {
        $this->client->jsonRequest(
            'POST',
            '/v1/admin/answers/products/invalid/send',
            [
                'email' => 'invalid',
            ],
            $this->authHeaders($this->adminToken)
        );

        self::assertEquals(422, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['errors' => [
            'productId' => 'This is not a valid UUID.',
            'email' => 'This value is not a valid email address.',
        ]], $data);
    }

    public function testSuccess(): void
    {
        $filePath = $this->fileSystemPath->getValue() . \DIRECTORY_SEPARATOR . RequestFixture::PRODUCT_FILEPATH;
        $this->createFile($filePath);

        self::assertFileExists($filePath);

        $this->client->jsonRequest(
            'POST',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/send',
            [
                'email' => RequestFixture::USER_EMAIL,
            ],
            $this->authHeaders($this->adminToken)
        );

        self::assertEquals(204, $this->client->getResponse()->getStatusCode());
        self::assertEmailCount(1);
        self::assertEmailAddressContains(
            self::getMailerMessage(0),
            'To',
            RequestFixture::USER_EMAIL
        );
    }

    private function createFile(string $path): void
    {
        $directory = \dirname($path);
        $result = mkdir($directory, 0o777, true);
        if (false === $result) {
            throw new RuntimeException('Unable to create directory ' . $directory);
        }
        $result = file_put_contents($path, '');
        if (false === $result) {
            throw new RuntimeException('Unable to write file ' . $path);
        }
    }
}
