<?php

namespace MP\Trait;

trait UseConfig
{
    public function getConfig(string $key): array
    {
        $configFile = MP_THEME_DIR . '/include/configs/' . $key . '-config.php';
        if (!file_exists($configFile)) {
            return [];
        }
        $config = require $configFile;
        return is_array($config) ? $config : [];
    }
}
