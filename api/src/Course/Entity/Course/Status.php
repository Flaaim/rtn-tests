<?php

declare(strict_types=1);

namespace App\Course\Entity\Course;

use Webmozart\Assert\Assert;

final class Status
{
    public const string PROCESSING = 'processing';
    public const string CREATED = 'created';
    public const string COMPLETED = 'completed';
    public const string RENDERING = 'rendering';

    private string $value;

    public function __construct(string $value)
    {
        Assert::oneOf($value, [self::PROCESSING, self::CREATED, self::COMPLETED, self::RENDERING]);
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public static function processing(): self
    {
        return new self(self::PROCESSING);
    }

    public static function created(): self
    {
        return new self(self::CREATED);
    }

    public static function completed(): self
    {
        return new self(self::COMPLETED);
    }

    public static function rendering(): self
    {
        return new self(self::RENDERING);
    }

    public function isRendering(): bool
    {
        return self::RENDERING === $this->value;
    }

    public function isProcessing(): bool
    {
        return self::PROCESSING === $this->value;
    }

    public function isCreated(): bool
    {
        return self::CREATED === $this->value;
    }

    public function isCompleted(): bool
    {
        return self::COMPLETED === $this->value;
    }
}
