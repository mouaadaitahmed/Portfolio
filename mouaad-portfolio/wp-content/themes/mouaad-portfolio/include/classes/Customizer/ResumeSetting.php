<?php

namespace MP\Customizer;

use MP\Trait\UseSingleton;

class ResumeSetting
{
    use UseSingleton;

    protected function __construct()
    {
        add_action('customize_register', [$this, 'register']);
    }

    public function register(\WP_Customize_Manager $wpCustomize): void
    {
        $wpCustomize->add_section('mp_portfolio', [
            'title' => __('Portfolio Settings', MP_TEXT_DOMAIN),
            'priority' => 30,
        ]);

        $wpCustomize->add_setting('mp_resume_url', [
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);

        $wpCustomize->add_control('mp_resume_url', [
            'label' => __('Resume PDF URL', MP_TEXT_DOMAIN),
            'section' => 'mp_portfolio',
            'type' => 'url',
            'description' => __('Direct link to your resume PDF for the Download Resume button.', MP_TEXT_DOMAIN),
        ]);
    }

    public static function getResumeUrl(): string
    {
        $url = get_theme_mod('mp_resume_url', '');
        $config = function_exists('mp_get_site_config') ? mp_get_site_config() : [];
        return $url !== '' ? $url : ($config['resume_url'] ?? '#');
    }
}
