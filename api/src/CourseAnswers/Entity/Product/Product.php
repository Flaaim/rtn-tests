<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Product;

use App\CourseAnswers\Entity\Payment\Amount;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
final class Product
{
    #[ORM\Column(type: 'product_status')]
    private Status $status;

    public function __construct(
        #[ORM\Id]
        #[ORM\Column(name: 'product_id', type: 'product_id', unique: true)]
        private ProductId $productId,
        #[ORM\Column(type: 'string', length: 255)]
        private string $name,
        #[ORM\Column(type: 'string', length: 25, unique: true)]
        private string $cipher,
        #[ORM\Column(type: 'string', length: 255, unique: true)]
        private string $courseId,
        #[ORM\Embedded(class: Amount::class, columnPrefix: false)]
        private Amount $amount,
        #[ORM\Column(type: 'string', length: 255)]
        private string $filePath,
        #[ORM\Column(type: 'string', length: 255, unique: true)]
        private string $slug,
        #[ORM\Column(type: 'datetime_immutable')]
        private DateTimeImmutable $addedAt,
        #[ORM\Column(type: 'string', nullable: true)]
        private ?string $categoryId = null,
    ) {}

    public function getId(): ProductId
    {
        return $this->productId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCipher(): string
    {
        return $this->cipher;
    }

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getAddedAt(): DateTimeImmutable
    {
        return $this->addedAt;
    }

    public function getCourseId(): string
    {
        return $this->courseId;
    }

    public function getCategoryId(): ?string
    {
        return $this->categoryId;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function edit(
        string $name,
        string $cipher,
        Amount $amount,
        string $filePath,
        string $slug,
        DateTimeImmutable $addedAt
    ): void {
        $this->name = $name;
        $this->cipher = $cipher;
        $this->amount = $amount;
        $this->filePath = $filePath;
        $this->slug = $slug;
        $this->addedAt = $addedAt;
    }

    public function recreateFilePath(): void {}

    public function changeAmount(Amount $amount): void
    {
        $this->amount = $amount;
    }

    public function changeCategory(string $categoryId): void
    {
        if ($this->categoryId === $categoryId) {
            return;
        }
        $this->categoryId = $categoryId;
    }

    public function rename(string $name, string $cipher, string $slug): void
    {
        if ($this->slug === $slug) {
            return;
        }
        $this->name = $name;
        $this->cipher = $cipher;
        $this->slug = $slug;
    }
}
