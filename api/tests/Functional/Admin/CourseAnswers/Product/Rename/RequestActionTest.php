<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\Rename;

use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Container\ContainerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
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
    private readonly ProductRepository $products;
    private readonly ContainerInterface $container;
    private string $adminToken;
    private string $userToken;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = self::createClient();

        $this->container = $this->client->getContainer();

        /** @var EntityManagerInterface $em */
        $em = $this->container->get(EntityManagerInterface::class);
        $this->products = new ProductRepository($em);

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

    public function testUnauthenticatedReturns401(): void
    {
        $this->client->jsonRequest('PUT', '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/rename');

        self::assertEquals(401, $this->client->getResponse()->getStatusCode());
    }

    public function testForbiddenForRegularUser(): void
    {
        $this->client->jsonRequest(
            'PUT',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/rename',
            [],
            $this->authHeaders($this->userToken)
        );

        self::assertEquals(403, $this->client->getResponse()->getStatusCode());
    }

    public function testSuccess(): void
    {
        $this->client->jsonRequest(
            'PUT',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/rename',
            [
                'name' => RequestFixture::PRODUCT_NEW_NAME,
                'cipher' => RequestFixture::PRODUCT_NEW_CIPHER,
            ],
            $this->authHeaders($this->adminToken)
        );

        self::assertEquals(204, $this->client->getResponse()->getStatusCode());

        $product = $this->products->get(new ProductId(RequestFixture::PRODUCT_ID));

        self::assertEquals(RequestFixture::PRODUCT_NEW_NAME, $product->getName());
        self::assertEquals(RequestFixture::PRODUCT_NEW_CIPHER, $product->getCipher());
    }

    public function testRenameActiveProduct(): void
    {
        $this->client->jsonRequest(
            'PUT',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ACTIVE_ID . '/rename',
            [
                'name' => RequestFixture::PRODUCT_NEW_NAME,
                'cipher' => RequestFixture::PRODUCT_NEW_CIPHER,
            ],
            $this->authHeaders($this->adminToken)
        );

        self::assertEquals(409, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['message' => 'Can not rename active product.'], $data);
    }

    public function testEmpty(): void
    {
        $this->client->jsonRequest(
            'PUT',
            '/v1/admin/answers/products/' . RequestFixture::PRODUCT_ID . '/rename',
            [],
            $this->authHeaders($this->adminToken)
        );

        self::assertEquals(422, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals([
            'errors' => [
                'name' => 'This value should not be blank.',
                'cipher' => 'This value should not be blank.',
            ],
        ], $data);
    }
}
