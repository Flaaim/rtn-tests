<?php

declare(strict_types=1);

namespace App\Course\Infrastructure\Integration;

use App\Course\Interfaces\ProductInterface;
use App\CourseAnswers\Api\ProductApi;
use App\CourseAnswers\Query\Product\GetProducts\ProductDTO;

final readonly class ProductModuleAdapter implements ProductInterface
{
    public function __construct(
        private ProductApi $productApi
    ) {}

    public function getProductCourse(string $courseId): ?array
    {
        $productDTO = $this->productApi->getProductByCourseId($courseId);

        if (null === $productDTO) {
            return null;
        }
        return [
            'productId' => $productDTO->productId,
            'name' => $productDTO->name,
            'amount' => $productDTO->amount,
            'filePath' => $productDTO->filePath,
            'addedAt' => $productDTO->addedAt,
        ];
    }

    public function getProducts(): array
    {
        /** @var ProductDTO[] $result */
        $result = $this->productApi->getProducts();

        $products = [];
        foreach ($result as $product) {
            $products[] = [
                'productId' => $product->productId,
                'cipher' => $product->cipher,
                'amount' => $product->amount,
                'courseId' => $product->courseId,
                'addedAt' => $product->addedAt,
            ];
        }
        return $products;
    }

    public function isActive(string $courseId): bool
    {
        return $this->productApi->isActive($courseId);
    }
}
