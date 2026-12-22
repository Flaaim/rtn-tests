<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Payment\Confirm;

use App\CourseAnswers\Entity\Payment\PaymentRepository;
use App\CourseAnswers\Entity\Payment\PaymentStatus;
use App\CourseAnswers\Event\Payment\PaymentConfirmed;
use App\Infrastructure\Payment\PaymentType;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Container\ContainerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Tests\Functional\FixturesLoader;

/**
 * @internal
 * @coversNothing
 */
final class RequestActionTest extends WebTestCase
{
    private readonly KernelBrowser $client;
    private readonly ContainerInterface $container;
    private readonly PaymentRepository $payments;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = self::createClient();
        $this->client->disableReboot();

        $this->container = $this->client->getContainer();

        $fixturesLoader = new FixturesLoader($this->container);
        $fixturesLoader->loadFixtures([RequestFixture::class]);

        $em = $this->container->get(EntityManagerInterface::class);
        $this->payments = new PaymentRepository($em);
    }

    public function testSuccess(): void
    {
        /** @var InMemoryTransport $transport */
        $transport = $this->client->getContainer()->get('messenger.transport.async_outbox');
        $transport->reset();

        $this->client->jsonRequest(
            'POST',
            '/v1/payment-events',
            [
                'event' => 'payment.succeeded',
                'object' => [
                    'id' => RequestFixture::EXTERNAL_ID,
                    'status' => 'succeeded',
                    'metadata' => ['payment_type' => PaymentType::ORDER->value],
                ],
            ],
        );

        self::assertEquals(200, $this->client->getResponse()->getStatusCode());

        $payment = $this->payments->findByExternalId(RequestFixture::EXTERNAL_ID);

        self::assertEquals(PaymentStatus::SUCCEEDED, $payment->getStatus());

        self::assertCount(1, $transport->getSent());
        $message = $transport->getSent()[0]->getMessage();

        self::assertInstanceOf(PaymentConfirmed::class, $message);
        self::assertEquals(ProductFixture::ORDER_ID, $message->orderId);
        self::assertEquals(RequestFixture::EMAIL, $message->email);
    }

    public function testExternalIdNotFound(): void
    {
        $this->client->jsonRequest(
            'POST',
            '/v1/payment-events',
            [
                'event' => 'payment.succeeded',
                'object' => [
                    'id' => RequestFixture::EXTERNAL_ID_NOT_FOUND,
                    'status' => 'succeeded',
                    'metadata' => ['payment_type' => PaymentType::ORDER->value],
                ],
            ],
        );

        self::assertEquals(200, $this->client->getResponse()->getStatusCode());
    }
}
