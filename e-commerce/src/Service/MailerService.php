<?php

namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

final class MailerService
{
    private MailerInterface $mailerInterface;
    private string $from;

    public function __construct(MailerInterface $mailerInterface, string $from)
    {
        $this->mailerInterface = $mailerInterface;
        $this->from = $from;
    }

    public function sendEmail(
        string $to,
        string $subject,
        string $template,
        array $context = []
    )
    {
        $email = (new TemplatedEmail())
            ->from($this->from)
            ->to($to)
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($context);

        $this->mailerInterface->send($email);
    }
}
