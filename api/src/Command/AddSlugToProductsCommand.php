<?php

declare(strict_types=1);

namespace App\Command;

use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Service\SlugGenerator\SlugGeneratorInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/** @psalm-suppress UnusedClass */
final class AddSlugToProductsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private SlugGeneratorInterface $slugGenerator,
    ) {
        parent::__construct();
    }

    public function configure(): void
    {
        $this->setName('app:add-slug-to-products')
            ->setDescription('Добавляет slug к продуктам');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $products = $this->em->getRepository(Product::class)->findAll();

        $updatedCount = 0;
        $batchSize = 100;

        foreach ($products as $i => $product) {
            $name = $product->getName();

            $slug = $this->slugGenerator->generate($name);

            $product->changeName($name, $slug);
            ++$updatedCount;

            if (($i % $batchSize) === 0) {
                $this->em->flush();
            }
        }
        $this->em->flush();

        $io->success(\sprintf('Успешно добавлено %d слагов.', $updatedCount));

        return Command::SUCCESS;
    }
}
