<?php

namespace MP\Asset;

use MP\Trait\UseSingleton;
use MP\Trait\UseConfig;

class EnqueueAssets
{
    use UseSingleton;
    use UseConfig;

    protected function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue']);
    }

    public function init(): void
    {
        // Already hooked
    }

    public function enqueue(): void
    {
        $cssPath = MP_THEME_DIR . '/assets/css/main.css';
        $version = file_exists($cssPath) ? (string) filemtime($cssPath) : MP_THEME_VERSION;

        wp_enqueue_style(
            'mp-main',
            MP_THEME_DIR_URI . '/assets/css/main.css',
            [],
            $version
        );

        wp_enqueue_script(
            'mp-main',
            MP_THEME_DIR_URI . '/assets/js/main.js',
            [],
            $version,
            true
        );

        wp_enqueue_script(
            'mp-i18n',
            MP_THEME_DIR_URI . '/assets/js/i18n.js',
            [],
            $version,
            true
        );

        wp_enqueue_script(
            'mp-toggles',
            MP_THEME_DIR_URI . '/assets/js/toggles.js',
            [],
            $version,
            true
        );

        wp_enqueue_script(
            'mp-contact',
            MP_THEME_DIR_URI . '/assets/js/contact.js',
            [],
            $version,
            true
        );

        wp_localize_script('mp-contact', 'mpContact', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'action' => \MP\Contact\AjaxHandler::ACTION,
            'nonce' => wp_create_nonce('mp_contact_nonce'),
        ]);
    }
}
