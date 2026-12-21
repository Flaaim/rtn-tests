<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

/** @psalm-suppress UnusedClass   */
final class OrderIdType extends StringType
{
    public const string NAME = 'order_id';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): mixed
    {
        return $value instanceof OrderId ? $value->getValue() : $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?OrderId
    {
        return !empty($value) ? new OrderId((string)$value) : null;
    }

    public function getName(): string
    {
        return self::NAME;
    }
}
