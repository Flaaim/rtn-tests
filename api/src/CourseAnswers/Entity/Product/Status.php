<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Product;

use Webmozart\Assert\Assert;

final class Status
{
    public const string DRAFT = 'draft';
    public const string ACTIVE = 'active';
    public const string ARCHIVED = 'archived';

    private string $value;

    public function __construct(string $value)
    {
        Assert::oneOf($value, [self::DRAFT, self::ACTIVE, self::ARCHIVED]);
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public static function draft(): self
    {
        return new self(self::DRAFT);
    }

    public static function active(): self
    {
        return new self(self::ACTIVE);
    }

    public static function archived(): self
    {
        return new self(self::ARCHIVED);
    }

    public function isDraft(): bool
    {
        return self::DRAFT === $this->value;
    }

    public function isActive(): bool
    {
        return self::ACTIVE === $this->value;
    }

    public function isArchived(): bool
    {
        return self::ARCHIVED === $this->value;
    }
}
