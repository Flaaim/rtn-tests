<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\JsonType;

/** @psalm-suppress UnusedClass   */
final class OrderItemType extends JsonType
{
    public const string NAME = 'order_items';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }
        $data = array_map(static fn (OrderItem $item) => [
            'itemId' => $item->getItemId(),
            'amount' => $item->getAmount(),
        ], $value);

        return parent::convertToDatabaseValue($data, $platform);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): array
    {
        $data = parent::convertToPHPValue($value, $platform);

        if (!\is_array($data)) {
            return [];
        }

        return array_map(
            static fn (array $item): OrderItem => new OrderItem(
                $item['itemId'],
                $item['amount']
            ),
            $data
        );
    }

    public function getName(): string
    {
        return self::NAME;
    }
}
