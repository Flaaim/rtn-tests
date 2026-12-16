<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\Course\Course\CourseScheduledToRenderHandler;

use App\Course\Entity\Course\CourseId;
use App\Course\Entity\Course\CourseRepository;
use App\Course\Entity\Course\Status;
use App\Course\Event\CourseScheduledToRender;
use App\Course\MessageHandler\CourseScheduledToRenderHandler;
use App\SharedDomain\Filesystem\InMemoryFileSystemPath;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Tests\Functional\Admin\Course\Course\RenderToFile\RequestFixture;
use Tests\Functional\FixturesLoader;

/**
 * @internal
 * @coversNothing
 */
final class ScheduledToHandlerTest extends KernelTestCase
{
    private readonly ContainerInterface $container;

    private readonly CourseRepository $courses;
    private readonly InMemoryFileSystemPath $fileSystemPath;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->container = self::getContainer();

        $fixturesLoader = new FixturesLoader($this->container);
        $fixturesLoader->loadFixtures([RequestFixture::class]);

        /** @var EntityManagerInterface $em */
        $em = $this->container->get(EntityManagerInterface::class);
        $this->courses = new CourseRepository($em);

        $this->fileSystemPath = InMemoryFileSystemPath::createReal();
    }

    public function testScheduledToRender(): void
    {
        /** @var InMemoryTransport $transport */
        $transport = $this->container->get('messenger.transport.async_outbox');
        $transport->reset();

        $handler = $this->container->get(CourseScheduledToRenderHandler::class);
        $event = new CourseScheduledToRender(
            RequestFixture::COURSE_ID,
        );

        $handler($event);

        self::assertFileExists(
            $this->fileSystemPath->getValue() .
            \DIRECTORY_SEPARATOR . RequestFixture::COURSE_ID .
            \DIRECTORY_SEPARATOR . RequestFixture::COURSE_ID . '.pdf'
        );
        $course = $this->courses->get(new CourseId(RequestFixture::COURSE_ID));

        self::assertEquals(Status::completed(), $course->getStatus());

        self::assertCount(1, $transport->getSent());

        $message = $transport->getSent()[0]->getMessage();
    }
}
