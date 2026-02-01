<?php

namespace MP;

use MP\Trait\UseSingleton;
use MP\Trait\UseConfig;

final class Bootstrap
{
    use UseSingleton;
    use UseConfig;

    public function loadSiteConfig(): self
    {
        require_once MP_THEME_DIR . '/include/configs/site-config.php';
        return $this;
    }

    public function boot(): void
    {
        $config = $this->getConfig('boot');

        foreach ($config['always'] ?? [] as $class) {
            if (class_exists($class)) {
                $class::instance();
            }
        }

        if (is_admin()) {
            foreach ($config['admin'] ?? [] as $class) {
                if (class_exists($class)) {
                    $class::instance();
                }
            }
        }

        if (!is_admin() && !wp_doing_ajax()) {
            foreach ($config['front'] ?? [] as $class) {
                if (class_exists($class)) {
                    $class::instance();
                }
            }
        }
    }
}
