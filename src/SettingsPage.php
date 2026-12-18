<?php declare(strict_types=1);

namespace Mgd\EuLabelWooCommerce;

final class SettingsPage
{
    private const GROUP = 'mgd_eu_label_mail';
    private const CAPABILITY = 'manage_woocommerce';

    public function register(): void
    {
        add_filter('option_page_capability_' . self::GROUP, static fn (): string => self::CAPABILITY);
        add_action('admin_init', [$this, 'registerOptions']);
        add_action('admin_menu', [$this, 'registerPage']);
    }

    public function registerOptions(): void
    {
        register_setting(self::GROUP, 'mgd_eu_label_mail_enabled', [
            'type' => 'string', 'default' => 'no',
            'sanitize_callback' => static fn ($value): string => $value === 'yes' ? 'yes' : 'no',
        ]);
        register_setting(self::GROUP, 'mgd_eu_label_mail_language', [
            'type' => 'string', 'default' => 'de',
            'sanitize_callback' => static fn ($value): string => $value === 'en' ? 'en' : 'de',
        ]);
    }

    public function registerPage(): void
    {
        add_submenu_page('woocommerce', 'MGD EU Label', 'MGD EU Label', self::CAPABILITY, 'mgd-eu-label', [$this, 'render']);
    }

    public function render(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            return;
        }
        ?>
        <div class="wrap">
            <h1>MGD EU Label</h1>
            <form method="post" action="options.php">
                <?php settings_fields(self::GROUP); ?>
                <p>
                    <input type="hidden" name="mgd_eu_label_mail_enabled" value="no">
                    <label>
                        <input type="checkbox" name="mgd_eu_label_mail_enabled" value="yes"
                            <?php checked('yes', get_option('mgd_eu_label_mail_enabled', 'no')); ?>>
                        EU-Gewährleistungsinformation als PDF an Kunden-Bestellbestätigungen anhängen
                    </label>
                </p>
                <p>
                    <label for="mgd-eu-label-language">Sprache des Hinweises</label>
                    <select id="mgd-eu-label-language" name="mgd_eu_label_mail_language">
                        <option value="de" <?php selected('de', get_option('mgd_eu_label_mail_language', 'de')); ?>>Deutsch</option>
                        <option value="en" <?php selected('en', get_option('mgd_eu_label_mail_language', 'de')); ?>>English</option>
                    </select>
                </p>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
