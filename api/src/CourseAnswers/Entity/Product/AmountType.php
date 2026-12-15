<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Product;

use Doctrine\DBAL\Types\StringType;
use Doctrine\DBAL\Platforms\AbstractPlatform;

/** @psalm-suppress  UnusedClass */
final class AmountType extends StringType
{
    public const string NAME = 'product_amount';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): mixed
    {
        return $value instanceof Amount ? $value->getValue() : $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?Amount
    {
        return !empty($value) ? new Amount((string)$value) : null;
    }

    public function getName(): string
    {
        return self::NAME;
    }
}
