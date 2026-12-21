<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Order\Create;

use App\CourseAnswers\Entity\Order\Order;
use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\CourseAnswers\Entity\Recipient\Email;
use App\Infrastructure\Doctrine\Flusher;
use DateTimeImmutable;
use DomainException;

final readonly class Handler
{
    public function __construct(
        private ProductRepository $products,
        private OrderRepository $orders,
        private Flusher $flusher,
    ) {}

    public function handle(Command $command): void
    {
        $orderId = new OrderId($command->orderId);
        $requestedIds = array_values(array_unique($command->items));

        $products = $this->products->findByIds($requestedIds);

        if (\count($products) !== \count($requestedIds)) {
            throw new DomainException('Some products were not found.');
        }

        /** @var Product[] $products */
        $orderItems = array_map(
            static function (Product $product) {
                if (null === $product->getAmount() || null === $product->getAmount()->getValue()) {
                    throw new DomainException('Amount of the product was not provided.');
                }
                return new OrderItem(
                    $product->getId()->getValue(),
                    $product->getAmount()->getValue()
                );
            },
            $products
        );

        $order = new Order($orderId, $orderItems, new Email($command->email), new DateTimeImmutable(), $command->userId);

        $this->orders->add($order);

        $this->flusher->flush();
    }
}
