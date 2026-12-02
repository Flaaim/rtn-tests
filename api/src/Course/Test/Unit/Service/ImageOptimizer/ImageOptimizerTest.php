<?php

declare(strict_types=1);

namespace App\Course\Test\Unit\Service\ImageOptimizer;

use App\Course\Service\ImageOptimizer\ImageOptimizer;
use App\SharedDomain\Filesystem\FileSystemPathInterface;
use App\SharedDomain\Filesystem\InMemoryFileSystemPath;
use DomainException;
use Imagine\Gd\Imagine;
use Imagine\Image\ImagineInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * @internal
 * @coversNothing
 */
final class ImageOptimizerTest extends TestCase
{
    private FileSystemPathInterface $fileSystemPath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fileSystemPath = InMemoryFileSystemPath::createReal();
    }

    public function testImageEmpty(): void
    {
        $optimizer = new ImageOptimizer(
            self::createStub(ImagineInterface::class),
            $this->fileSystemPath,
            self::createStub(LoggerInterface::class),
        );
        $image = '';

        $optimizer->optimize($image, 480, 360);
    }

    public function testIsNotFile(): void
    {
        $optimizer = new ImageOptimizer(
            self::createStub(ImagineInterface::class),
            $this->fileSystemPath,
            $logger = $this->createMock(LoggerInterface::class),
        );

        $image = 'test';
        $logger->expects(self::once())
            ->method('error')
            ->with('File does not exist: /tmp/phpunit_real_storage/test');

        $result = $optimizer->optimize($image, 480, 360);
        self::assertEquals('', $result);
    }

    public function testInvalidFile(): void
    {
        $optimizer = new ImageOptimizer(
            new Imagine(),
            $this->fileSystemPath,
            $logger = $this->createMock(LoggerInterface::class),
        );
        $file = $this->createFile('test');
        $absoluteFilePath = $this->fileSystemPath->getValue() . \DIRECTORY_SEPARATOR . $file;

        $logger->expects(self::once())->method('error')->with('Unable to optimize file ' . $absoluteFilePath, [
            'message' => 'Unable to open image ' . $absoluteFilePath,
            'file' => $absoluteFilePath,
        ]);

        $result = $optimizer->optimize($file, 480, 360);
        self::assertEquals('', $result);
    }

    private function createFile(string $content): string
    {
        $filename = uniqid('test_', true);
        $filePath = $this->fileSystemPath->getValue() . \DIRECTORY_SEPARATOR . $filename;

        $fileResult = file_put_contents($filePath, $content);

        if (false === $fileResult) {
            throw new DomainException('Unable to write file ' . $filePath);
        }
        return $filename;
    }
}
