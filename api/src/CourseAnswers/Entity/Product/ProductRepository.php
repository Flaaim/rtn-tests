<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Product;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use DomainException;

final readonly class ProductRepository
{
    private EntityRepository $repo;

    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private EntityManagerInterface $em
    ) {
        $this->repo = $em->getRepository(Product::class);
    }

    public function add(Product $product): void
    {
        $this->em->persist($product);
    }

    public function findByCourseId(string $courseId): ?Product
    {
        return $this->repo->findOneBy(['courseId' => $courseId]);
    }

    public function get(ProductId $id): Product
    {
        $product = $this->repo->find($id);
        if (null === $product) {
            throw new DomainException('Product not found.');
        }
        return $product;
    }

    public function hasById(ProductId $id): bool
    {
        return $this->repo->count(['productId' => $id->getValue()]) > 0;
    }

    public function remove(Product $product): void
    {
        $this->em->remove($product);
    }

    public function hasByCategoryId(string $categoryId): bool
    {
        return $this->repo->count(['categoryId' => $categoryId]) > 0;
    }

    public function hasBySlug(string $slug): bool
    {
        return $this->repo->createQueryBuilder('t')
            ->select('COUNT(t.productId)')
            ->andWhere('t.slug = :slug')
            ->setParameter(':slug', $slug)
            ->getQuery()->getSingleScalarResult() > 0;
    }

    public function findByIds(array $ids): array
    {
        return $this->repo->createQueryBuilder('t')
            ->andWhere('t.productId IN (:ids)')
            ->andWhere('t.status = :status')
            ->setParameter('ids', $ids, ArrayParameterType::STRING)
            ->setParameter('status', Status::ACTIVE)
            ->getQuery()
            ->getResult();
    }
}
