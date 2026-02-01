<?php

if (!function_exists('mp_get_site_config')) {
    function mp_get_site_config(): array
    {
        static $config = null;
        if ($config === null) {
            $file = MP_THEME_DIR . '/include/configs/site-config.php';
            $config = file_exists($file) ? (require $file) : [];
        }
        return is_array($config) ? $config : [];
    }
}
