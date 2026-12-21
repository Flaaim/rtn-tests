<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Service;

use App\CourseAnswers\Service\ProductSender;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email as SymfonyEmail;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

/**
 * @internal
 * @coversNothing
 */
final class ProductSenderTest extends TestCase
{
    public function testSuccess(): void
    {
        $to = 'test@email.ru';
        $template = 'product/mail.html.twig';
        $filePaths = ['file/path.pdf'];
        $orderId = '750b1535-4782-4db7-b33b-7f6a37f46ad8';

        $loader = new ArrayLoader([
            $template => '<p>Template file: {orderId}</p>',
        ]);
        $twig = new Environment($loader);

        $symfonyEmail = new SymfonyEmail()
            ->to($to)
            ->subject('Ответы на вопросы тестирования.')
            ->html($twig->render($template, ['orderId' => $orderId]));

        foreach ($filePaths as $filePath) {
            $symfonyEmail->addPart(new DataPart(new File($filePath)));
        }


        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::once())->method('send')
            ->willReturnCallback(static function (SymfonyEmail $message) use ($symfonyEmail): int {
                self::assertEquals($symfonyEmail->getTo(), $message->getTo());
                self::assertEquals($symfonyEmail->getSubject(), $message->getSubject());
                self::assertEquals($symfonyEmail->getAttachments(), $message->getAttachments());
                self::assertStringContainsString((string)$symfonyEmail->getHtmlBody(), (string)$message->getHtmlBody());
                return 1;
            });

        $sender = new ProductSender($mailer, $twig);

        $sender->send($to, $filePaths, $orderId);
    }

    public function testError(): void
    {
        $to = 'test@email.ru';
        $template = 'product/mail.html.twig';
        $filePaths = ['file/path.pdf'];
        $orderId = '750b1535-4782-4db7-b33b-7f6a37f46ad8';

        $loader = new ArrayLoader([
            $template => '<p>Template file: {orderId}</p>',
        ]);
        $twig = new Environment($loader);

        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects(self::once())->method('send')->willThrowException(new TransportException('Transport failed'));

        $sender = new ProductSender($mailer, $twig);
        self::expectException(TransportException::class);

        $sender->send($to, $filePaths, $orderId);
    }
}
