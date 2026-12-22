<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\CourseAnswers\Entity\Recipient\RecipientId;
use App\CourseAnswers\Entity\Recipient\RecipientRepository;
use App\CourseAnswers\Event\Recipient\RecipientCreated;
use App\CourseAnswers\Service\ProductSender;
use App\Infrastructure\Doctrine\Flusher;
use App\SharedDomain\Filesystem\FileSystemPathInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Throwable;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class RecipientCreatedHandler
{
    public function __construct(
        private ProductRepository $products,
        private OrderRepository $orders,
        private ProductSender $sender,
        private RecipientRepository $recipients,
        private FileSystemPathInterface $coursePath,
        private LoggerInterface $logger,
        private Flusher $flusher
    ) {}

    public function __invoke(RecipientCreated $event): void
    {
        $order = $this->orders->get(new OrderId($event->orderId));

        $productsIds = $order->getItemIds();
        /** @var Product[] $products */
        $products = $this->products->findByIds($productsIds);
        $recipient = $this->recipients->get(new RecipientId($event->recipientId));

        if (empty($products)) {
            $recipient->failed('Products for order not found.');
            $this->flusher->flush();
            return;
        }

        $filePaths = array_map(
            fn (Product $product): string => $this->coursePath->getValue() . \DIRECTORY_SEPARATOR . $product->getFilePath(),
            $products
        );
        $failed = false;
        foreach ($filePaths as $filePath) {
            if (!file_exists($filePath)) {
                $recipient->failed("File {$filePath} does not exist");
                $failed = true;
                break;
            }
        }

        if ($failed) {
            $this->flusher->flush();
            return;
        }

        try {
            $this->sender->send(
                $event->email,
                $filePaths,
                $order->getId()->getValue()
            );
            $recipient->sent();
        } catch (Throwable $throwable) {
            $recipient->failed(mb_substr($throwable->getMessage(), 0, 255));

            $this->logger->error('Failed to send order products: ' . $throwable->getMessage(), [
                'exception' => $throwable,
                'recipientId' => $event->recipientId,
            ]);
        }

        $this->flusher->flush();
    }
}
