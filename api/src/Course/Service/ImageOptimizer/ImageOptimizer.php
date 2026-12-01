<?php

declare(strict_types=1);

namespace App\Course\Service\ImageOptimizer;

use App\SharedDomain\Filesystem\FileSystemPathInterface;
use Imagine\Image\Box;
use Imagine\Image\ImagineInterface;

/** @psalm-suppress UnusedClass */
final readonly class ImageOptimizer implements ImageOptimizerInterface
{
    private const int MAX_WIDTH = 200;
    private const int MAX_HEIGHT = 150;

    public function __construct(
        private ImagineInterface $imagine,
        private FileSystemPathInterface $questionPath,
    ) {}

    public function optimize(array $questions): void
    {
        foreach ($questions as $question) {
            $imgUrl = $question->getQuestionImg();
            if ('' !== $imgUrl) {
                $filePath = $this->questionPath->getValue() . \DIRECTORY_SEPARATOR . $imgUrl;
                $this->resize($filePath);
            }
            foreach ($question->getAnswers() as $answer) {
                $imgUrl = $answer->getAnswerImg();
                if ('' !== $imgUrl) {
                    $filePath = $this->questionPath->getValue() . \DIRECTORY_SEPARATOR . $imgUrl;
                    $this->resize($filePath);
                }
            }
        }
    }

    private function resize(string $filePath): void
    {
        if (!is_file($filePath)) {
            return;
        }

        $photo = $this->imagine->open($filePath);
        $size = $photo->getSize();

        if ($size->getWidth() <= self::MAX_WIDTH && $size->getHeight() <= self::MAX_HEIGHT) {
            return;
        }

        $resizedPhoto = $photo->thumbnail(
            new Box(self::MAX_WIDTH, self::MAX_HEIGHT),
        );

        $resizedPhoto->strip()->save($filePath, [
            'jpeg_quality' => 55,
            'png_compression_level' => 9,
            'webp_quality' => 75,
        ]);
    }
}
