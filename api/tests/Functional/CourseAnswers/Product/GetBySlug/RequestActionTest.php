<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Product\GetBySlug;

use Psr\Container\ContainerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Tests\Functional\FixturesLoader;
use Tests\Functional\Json;

/**
 * @internal
 * @coversNothing
 */
final class RequestActionTest extends WebTestCase
{
    private readonly KernelBrowser $client;
    private readonly ContainerInterface $container;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = self::createClient();

        $this->container = $this->client->getContainer();

        $fixturesLoader = new FixturesLoader($this->container);
        $fixturesLoader->loadFixtures([RequestFixture::class]);
    }

    public function testSuccess(): void
    {
        $this->client->jsonRequest(
            'GET',
            '/v1/answers/products/' . RequestFixture::PRODUCT_ACTIVE_SLUG
        );

        self::assertEquals(200, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertArrayHasKey('productId', $data);
        self::assertArrayHasKey('name', $data);
        self::assertArrayHasKey('cipher', $data);
        self::assertArrayHasKey('amount', $data);
        self::assertArrayHasKey('addedAt', $data);
    }

    public function testInactive(): void
    {
        $this->client->jsonRequest(
            'GET',
            '/v1/answers/products/' . RequestFixture::PRODUCT_INACTIVE_SLUG
        );

        self::assertEquals(409, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['message' => 'No product with slug ' . RequestFixture::PRODUCT_INACTIVE_SLUG], $data);
    }
}
