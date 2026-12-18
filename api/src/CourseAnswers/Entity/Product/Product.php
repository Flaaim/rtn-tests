<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Product;

use App\CourseAnswers\Event\Product\ProductCreated;
use App\CourseAnswers\Event\Product\ProductReRendered;
use App\SharedDomain\AggregateRoot;
use App\SharedDomain\Event\EventTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use DomainException;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
final class Product implements AggregateRoot
{
    use EventTrait;
    #[ORM\Column(type: 'product_status')]
    private Status $status;

    public function __construct(
        #[ORM\Id]
        #[ORM\Column(name: 'product_id', type: 'product_id')]
        private ProductId $productId,
        #[ORM\Column(type: 'string', length: 255)]
        private string $name,
        #[ORM\Column(type: 'string', length: 25)]
        private string $cipher,
        #[ORM\Column(type: 'string', length: 255, unique: true)]
        private string $courseId,
        #[ORM\Column(type: 'string', length: 255)]
        private string $filePath,
        #[ORM\Column(type: 'string', length: 255, unique: true)]
        private string $slug,
        #[ORM\Column(type: 'datetime_immutable')]
        private DateTimeImmutable $addedAt,
        #[ORM\Column(name: 'amount', type: 'product_amount', nullable: true)]
        private ?Amount $amount = null,
        #[ORM\Column(type: 'string', nullable: true)]
        private ?string $categoryId = null,
    ) {
        $this->status = Status::draft();
        $this->recordEvent(
            new ProductCreated($this->productId->getValue(), $this->name)
        );
    }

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

    public function getAmount(): ?Amount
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

    public function changeAmount(Amount $amount): void
    {
        $this->amount = $amount;
    }

    public function changeCategory(string $categoryId): void
    {
        if ($this->status->isActive()) {
            throw new DomainException('Can not change category an active product.');
        }
        if ($this->categoryId === $categoryId) {
            return;
        }
        $this->categoryId = $categoryId;
    }

    public function activate(): void
    {
        if ($this->status->isActive()) {
            return;
        }
        if (null === $this->getAmount()) {
            throw new DomainException('Can not activate product without amount.');
        }
        if (null === $this->getCategoryId()) {
            throw new DomainException('Can not activate product without category.');
        }
        $this->status = Status::active();
    }

    public function archive(): void
    {
        if ($this->status->isArchived()) {
            return;
        }
        $this->status = Status::archived();
    }

    public function rename(string $name, string $cipher, string $slug): void
    {
        if ($this->status->isActive()) {
            throw new DomainException('Can not rename active product.');
        }
        if ($this->slug === $slug) {
            return;
        }
        $this->name = $name;
        $this->cipher = $cipher;
        $this->slug = $slug;
    }

    public function reRenderFile(string $filePath): void
    {
        $this->filePath = $filePath;
        $this->addedAt = new DateTimeImmutable();
        $this->recordEvent(
            new ProductReRendered(
                $this->getId()->getValue(),
                $this->getName()
            )
        );
    }

    public function getAggregateId(): string
    {
        return $this->productId->getValue();
    }
}
