<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Order\Create;

use App\CourseAnswers\Event\Order\OrderCreated;
use App\CourseAnswers\Event\Payment\PaymentCreated;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Tests\Functional\FixturesLoader;
use Tests\Functional\Json;

/**
 * @internal
 * @coversNothing
 */
final class RequestActionTest extends WebTestCase
{
    private readonly KernelBrowser $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = self::createClient();
        $this->client->disableReboot();

        $container = $this->client->getContainer();

        $fixtureLoader = new FixturesLoader($container);
        $fixtureLoader->loadFixtures([RequestFixture::class]);
    }

    public function testSuccess(): void
    {
        $this->client->catchExceptions(false);
        /** @var InMemoryTransport $transport */
        $transport = $this->client->getContainer()->get('messenger.transport.async_outbox');

        $this->client->jsonRequest('POST', '/v1/answers/orders', [
            'items' => [RequestFixture::PRODUCT_ID_ONE, RequestFixture::PRODUCT_ID_TWO],
            'email' => 'test@email.ru',
            'returnUrl' => 'http://localhost.ru',
        ]);

        self::assertEquals(201, $this->client->getResponse()->getStatusCode());

        self::assertCount(2, $transport->getSent());

        $orderMessages = array_filter($transport->getSent(), static fn ($envelope) => $envelope->getMessage() instanceof OrderCreated);
        $orderMessage = end($orderMessages);
        self::assertInstanceOf(OrderCreated::class, $orderMessage->getMessage());

        $paymentMessages = array_filter($transport->getSent(), static fn ($envelope) => $envelope->getMessage() instanceof PaymentCreated);
        $paymentMessage = end($paymentMessages);
        self::assertInstanceOf(PaymentCreated::class, $paymentMessage->getMessage());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertArrayHasKey('orderId', $data);
        self::assertArrayHasKey('paymentId', $data);
        self::assertArrayHasKey('confirmationUrl', $data);

        self::assertNotNull($data['confirmationUrl']);
        self::assertNotNull($data['orderId']);
        self::assertNotNull($data['paymentId']);
    }

    public function testEmptyItems(): void
    {
        $this->client->jsonRequest('POST', '/v1/answers/orders', [
            'items' => [],
            'email' => 'test@email.ru',
            'returnUrl' => 'http://localhost.ru',
        ]);

        self::assertEquals(422, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals([
            'errors' => [
                'items' => 'This collection should contain 1 element or more.',
            ],
        ], $data);
    }

    public function testInvalidEmail(): void
    {
        $this->client->jsonRequest('POST', '/v1/answers/orders', [
            'items' => ['b0cf090c-8f57-443b-ba21-0d88b94eaa1c', 'b9be2492-8746-4588-bed7-a5e41e463055'],
            'email' => 'invalid',
            'returnUrl' => 'http://localhost.ru',
        ]);

        self::assertEquals(422, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['errors' => [
            'email' => 'This value is not a valid email address.',
        ]], $data);
    }

    public function testProductNotFound(): void
    {
        $this->client->jsonRequest('POST', '/v1/answers/orders', [
            'items' => ['217b718f-b19d-4514-a94d-0e4b2110f527'],
            'email' => 'test@email.ru',
            'returnUrl' => 'http://localhost.ru',
        ]);

        self::assertEquals(409, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['message' => 'Some products were not found.'], $data);
    }

    public function testNotActiveProduct(): void
    {
        $this->client->jsonRequest('POST', '/v1/answers/orders', [
            'items' => [RequestFixture::PRODUCT_INACTIVE_ID],
            'email' => 'test@email.ru',
            'returnUrl' => 'http://localhost.ru',
        ]);

        self::assertEquals(409, $this->client->getResponse()->getStatusCode());

        self::assertJson($body = $this->client->getResponse()->getContent());

        $data = Json::decode($body);

        self::assertEquals(['message' => 'Some products were not found.'], $data);
    }
}
