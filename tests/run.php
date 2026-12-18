<?php declare(strict_types=1);

use Mgd\EuLabelWooCommerce\OrderConfirmationNotice;

class WC_Order {}
class WC_Email
{
    public function __construct(public string $id) {}
}

$options = [];
function get_option(string $key, string $default): string
{
    return $GLOBALS['options'][$key] ?? $default;
}
function esc_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

require dirname(__DIR__) . '/src/OrderConfirmationNotice.php';

$directory = dirname(__DIR__) . '/assets/mail';
$notice = new OrderConfirmationNotice($directory);
$order = new WC_Order();
$existing = ['/example/invoice.pdf'];
assert($notice->attach($existing, 'customer_processing_order', $order) === $existing);
$options['mgd_eu_label_mail_enabled'] = 'yes';
$attachments = $notice->attach($existing, 'customer_processing_order', $order);
assert($attachments === [...$existing, $directory . '/EU-Gewaehrleistung.pdf']);
assert($notice->attach($attachments, 'customer_processing_order', $order) === $attachments);
assert($notice->attach($existing, 'new_order', $order) === $existing);
assert($notice->attach($existing, 'customer_processing_order', null) === $existing);
assert($notice->attach($existing, 'customer_completed_order', $order) === $existing);

$options['mgd_eu_label_mail_language'] = 'en';
assert($notice->attach($existing, 'customer_on_hold_order', $order) === [...$existing, $directory . '/EU-Legal-Guarantee.pdf']);
foreach ([false, true] as $plain) {
    ob_start();
    $notice->describe($order, false, $plain, new WC_Email('customer_on_hold_order'));
    $body = ob_get_clean();
    assert(str_contains($body, 'attached as a PDF'));
    assert(str_starts_with($body, '<p>') === !$plain);
}
ob_start();
$notice->describe($order, true, false, new WC_Email('new_order'));
assert(ob_get_clean() === '');
$manifest = json_decode(file_get_contents($directory . '/sources.json'), true, 32, JSON_THROW_ON_ERROR);
foreach ($manifest['files'] as $name => $info) {
    assert(str_starts_with(file_get_contents($directory . '/' . $name), '%PDF-'));
    assert(hash_file('sha256', $directory . '/' . $name) === $info['sha256']);
}
echo "Bestellmails, PDF, Sprachen und vorhandene Anhänge geprüft.\n";
