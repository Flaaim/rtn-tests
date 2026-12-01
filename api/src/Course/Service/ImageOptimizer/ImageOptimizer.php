<?php

declare(strict_types=1);

namespace App\Course\Service\ImageOptimizer;

use App\SharedDomain\Filesystem\FileSystemPathInterface;
use Imagine\Image\Box;
use Imagine\Image\ImagineInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/** @psalm-suppress UnusedClass */
final readonly class ImageOptimizer implements ImageOptimizerInterface
{
    private const int QUALITY = 80;

    public function __construct(
        private ImagineInterface $imagine,
        private FileSystemPathInterface $questionPath,
        private LoggerInterface $logger
    ) {}

    public function optimize(string $imagePath, int $width, int $height): string
    {
        if ('' === $imagePath) {
            return '';
        }

        $absoluteFilePath = $this->questionPath->getValue() . \DIRECTORY_SEPARATOR . $imagePath;

        if (!is_file($absoluteFilePath)) {
            $this->logger->error('File does not exist: ' . $absoluteFilePath);
            return '';
        }

        try {
            $photo = $this->imagine->open($absoluteFilePath);

            $size = $photo->getSize();

            if ($size->getWidth() > $width || $size->getHeight() > $height) {
                $photo = $photo->thumbnail(new Box($width, $height));
            }

            $photo->strip();

            $extension = strtolower(pathinfo($absoluteFilePath, PATHINFO_EXTENSION));
            $format = match ($extension) {
                'png' => 'png',
                'webp' => 'webp',
                'gif' => 'gif',
                default => 'jpeg',
            };

            $options = match ($format) {
                'png' => ['png_compression_level' => 6],
                'jpeg', 'webp' => ['quality' => self::QUALITY],
                default => [],
            };

            $binaryContent = $photo->get($format, $options);

            return \sprintf('data:image/%s;base64,%s', $format, base64_encode($binaryContent));
        } catch (Throwable $e) {
            $this->logger->error('Unable to optimize file ' . $absoluteFilePath, [
                'message' => $e->getMessage(),
                'file' => $absoluteFilePath,
            ]);
            return '';
        }
    }
}
