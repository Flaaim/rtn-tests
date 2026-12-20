<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class CartIdType extends StringType
{
    public const string NAME = 'cart_id';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): mixed
    {
        return $value instanceof CartId ? $value->getValue() : $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?CartId
    {
        return !empty($value) ? new CartId((string)$value) : null;
    }

    public function getName(): string
    {
        return self::NAME;
    }
}
