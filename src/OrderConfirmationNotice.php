<?php declare(strict_types=1);

namespace Mgd\EuLabelWooCommerce;

final class OrderConfirmationNotice
{
    private const ORDER_EMAILS = ['customer_processing_order', 'customer_on_hold_order'];

    public function __construct(private string $assetDirectory)
    {
    }

    public function attach(array $attachments, string $emailId, mixed $order, mixed $email = null): array
    {
        $path = $this->pdfPath($emailId, $order);
        if ($path === null) {
            return $attachments;
        }
        foreach ($attachments as $attachment) {
            if (is_string($attachment) && basename($attachment) === basename($path)) {
                return $attachments;
            }
        }
        $attachments[] = $path;

        return $attachments;
    }

    public function describe(mixed $order, bool $sentToAdmin, bool $plainText, mixed $email): void
    {
        if ($sentToAdmin || !$email instanceof \WC_Email) {
            return;
        }

        $path = $this->pdfPath($email->id, $order);
        if ($path === null) {
            return;
        }

        $notice = str_ends_with($path, 'EU-Legal-Guarantee.pdf')
            ? 'The official EU notice on the legal guarantee is attached as a PDF.'
            : 'Die offizielle EU-Information zur gesetzlichen Gewährleistung finden Sie als PDF im Anhang.';
        if ($plainText) {
            echo "\n\n" . $notice . "\n";
            return;
        }

        echo '<p>' . esc_html($notice) . '</p>';
    }

    private function pdfPath(string $emailId, mixed $order): ?string
    {
        if (!$order instanceof \WC_Order || !in_array($emailId, self::ORDER_EMAILS, true)
            || get_option('mgd_eu_label_mail_enabled', 'no') !== 'yes'
        ) {
            return null;
        }

        // Nur mitgelieferte Originalseiten, keine vom Benutzer vorgegebenen Pfade oder URL-Abrufe.
        $name = get_option('mgd_eu_label_mail_language', 'de') === 'en'
            ? 'EU-Legal-Guarantee.pdf' : 'EU-Gewaehrleistung.pdf';
        $path = $this->assetDirectory . '/' . $name;

        return is_readable($path) && is_file($path) ? $path : null;
    }
}
