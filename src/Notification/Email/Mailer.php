<?php

declare(strict_types=1);

namespace App\Notification\Email;

use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

readonly class Mailer
{
    public function __construct(
        private MailerInterface $mailer,
        private array           $config
    ) {
    }

    /**
     * @throws TransportExceptionInterface
     */
    public function send(string $to, string $subject, string $htmlContent, ?string $textContent = null): void
    {
        $fromEmail = (string) ($this->config['from_email'] ?? 'powiadomienia@kyokushin-wejherowo.com.pl');
        $from = new Address($fromEmail, 'Klub Karate Kyokushin');

        $plainText = $textContent ?? $this->htmlToPlainText($htmlContent);

        $email = (new Email())
            ->from($from)
            ->to($to)
            ->subject($subject)
            ->html($htmlContent)
            ->text($plainText);

        $this->mailer->send($email);
    }

    private function htmlToPlainText(string $html): string
    {
        $withBreaks = preg_replace('/<\/(p|div|h[1-6]|li|tr|br)\s*>/i', "\n", $html) ?? $html;
        $decoded = html_entity_decode(strip_tags($withBreaks), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $lines = preg_split('/\R+/', $decoded) ?: [];

        return trim(implode("\n", array_map('trim', $lines)));
    }
}