<?php
// Run against a WordPress test site with: wp eval-file tests/integration/astra-smoke.php
if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}

require_once ABSPATH . 'wp-admin/includes/plugin.php';
if (get_template() !== 'astra') {
    WP_CLI::error('Activate Astra or an Astra child theme before running this check.');
}

$loaded = false;
foreach (get_plugins() as $file => $metadata) {
    if (basename($file) === 'ma-galerie-automatique.php' && is_plugin_active($file)) {
        $loaded = true;
        break;
    }
}
if (!$loaded || !(has_action('wp_ajax_mga_save_settings'))) {
    WP_CLI::error('WP-ma-galerie-automatique-JLG did not initialize under Astra.');
}
WP_CLI::success('WP-ma-galerie-automatique-JLG initialized under Astra.');
