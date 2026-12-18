<?php declare(strict_types=1);
/**
 * Plugin Name: MGD EU Label für WooCommerce
 * Description: Ergänzt WooCommerce-Bestellbestätigungen um den offiziellen EU-Gewährleistungshinweis als PDF.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 * Author: Michael Gahn DESIGN
 * License: GPL-2.0-or-later
 * Text Domain: mgd-eu-label-woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

require __DIR__ . '/src/OrderConfirmationNotice.php';
require __DIR__ . '/src/SettingsPage.php';

add_action('plugins_loaded', static function (): void {
    if (!class_exists('WooCommerce')) {
        return;
    }

    $notice = new \Mgd\EuLabelWooCommerce\OrderConfirmationNotice(__DIR__ . '/assets/mail');
    add_filter('woocommerce_email_attachments', [$notice, 'attach'], 10, 4);
    add_action('woocommerce_email_order_meta', [$notice, 'describe'], 20, 4);
    (new \Mgd\EuLabelWooCommerce\SettingsPage())->register();
});
