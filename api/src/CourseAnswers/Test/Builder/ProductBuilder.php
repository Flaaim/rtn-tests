<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Builder;

use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\Status;
use DateTimeImmutable;

final class ProductBuilder
{
    private Status $status;
    private ProductId $productId;
    private string $name;
    private string $cipher;
    private string $courseId;
    private Amount $amount;
    private string $filePath;
    private string $slug;
    private DateTimeImmutable $addedAt;
    private string $categoryId;

    public function __construct(
    ) {
        $this->productId = new ProductId('61b137e9-12d8-4260-b1ae-5f643e6fcc60');
        $this->name = 'Оказание первой помощи';
        $this->cipher = 'ОТ 201.18';
        $this->courseId = 'd4180097-ef4e-47d7-b4da-4e29c1d8ce7b';
        $this->amount = new Amount('450.00');
        $this->filePath = 'file/test.pdf';
        $this->addedAt = new DateTimeImmutable('now');
        $this->categoryId = '0244638d-9185-44a3-b0d9-43a5b6e60551';
        $this->slug = 'test-slug-product';
        $this->status = Status::draft();
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withProductId(ProductId $productId): self
    {
        $clone = clone $this;
        $clone->productId = $productId;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withName(string $name): self
    {
        $clone = clone $this;
        $clone->name = $name;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withCipher(string $cipher): self
    {
        $clone = clone $this;
        $clone->cipher = $cipher;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withCourseId(string $courseId): self
    {
        $clone = clone $this;
        $clone->courseId = $courseId;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withAmount(Amount $amount): self
    {
        $clone = clone $this;
        $clone->amount = $amount;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withFilePath(string $filePath): self
    {
        $clone = clone $this;
        $clone->filePath = $filePath;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withCategoryId(string $categoryId): self
    {
        $clone = clone $this;
        $clone->categoryId = $categoryId;
        return $clone;
    }

    public function active(): self
    {
        $clone = clone $this;
        $clone->status = Status::active();
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withSlug(string $slug): self
    {
        $clone = clone $this;
        $clone->slug = $slug;
        return $clone;
    }

    public function build(): Product
    {
        $product = new Product(
            $this->productId,
            $this->name,
            $this->cipher,
            $this->courseId,
            $this->filePath,
            $this->slug,
            $this->addedAt,
            $this->amount,
            $this->categoryId
        );

        if ($this->status->isActive()) {
            $product->activate();
        }

        $product->releaseEvents();

        return $product;
    }
}
