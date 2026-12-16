<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\IsActive;

use App\CourseAnswers\Query\Product\IsActive\Query;
use App\CourseAnswers\Query\Product\IsActive\QueryHandler;
use App\CourseAnswers\Query\Product\ProductFetcher;
use App\CourseAnswers\Query\Product\ProductFetcherInterface;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Tests\Functional\FixturesLoader;

/**
 * @internal
 * @coversNothing
 */
final class IsActiveHandlerTest extends KernelTestCase
{
    private readonly ContainerInterface $container;

    private readonly ProductFetcherInterface $products;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->container = self::getContainer();

        /** @var Connection $conn */
        $conn = $this->container->get(Connection::class);
        $this->products = new ProductFetcher($conn);

        $fixturesLoader = new FixturesLoader($this->container);
        $fixturesLoader->loadFixtures([RequestFixture::class]);
    }

    public function testIsActive(): void
    {
        $handler = new QueryHandler($this->products);

        $result = $handler->handle(new Query(RequestFixture::COURSE_ID_ACTIVE));

        self::assertTrue($result);
    }

    public function testIsNotActive(): void
    {
        $handler = new QueryHandler($this->products);

        $result = $handler->handle(new Query(RequestFixture::COURSE_ID_INACTIVE));

        self::assertFalse($result);
    }
}
