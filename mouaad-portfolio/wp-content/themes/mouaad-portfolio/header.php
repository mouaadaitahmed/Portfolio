<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="mp-boot-loader" id="mp-boot-loader" aria-hidden="true" aria-live="polite">
    <div class="mp-boot-loader__inner">
        <p class="mp-boot-loader__text">LOADING...</p>
        <div class="mp-boot-loader__pointer" aria-hidden="true"></div>
        <div class="mp-boot-loader__bar-wrap" id="mp-boot-loader-bar-wrap" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
            <!-- Blocks filled by JS -->
        </div>
        <p class="mp-boot-loader__percent" id="mp-boot-loader-percent">0%</p>
    </div>
</div>

<header class="mp-header" role="banner">
    <div class="mp-header__inner">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="mp-header__logo" aria-label="<?php esc_attr_e('Home', MP_TEXT_DOMAIN); ?>">
            <?php if (file_exists(MP_THEME_DIR . '/assets/img/logo.svg')) : ?>
                <img src="<?php echo esc_url(MP_THEME_DIR_URI . '/assets/img/logo.svg'); ?>" alt="M" width="40" height="40">
            <?php else : ?>
                <svg class="mp-header__logo-svg" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true">
                    <rect x="8" y="8" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 12 L28 12 L20 28 Z" fill="currentColor"/>
                </svg>
            <?php endif; ?>
        </a>

        <nav class="mp-nav mp-nav--desktop" aria-label="<?php esc_attr_e('Main navigation', MP_TEXT_DOMAIN); ?>">
            <ul class="mp-nav__list">
                <li><a href="#about" class="mp-nav__link" data-i18n="nav_about">About</a></li>
                <li><a href="#skills" class="mp-nav__link" data-i18n="nav_skills">Skills</a></li>
                <li><a href="#projects" class="mp-nav__link" data-i18n="nav_projects">Projects</a></li>
                <li><a href="#contact" class="mp-nav__link" data-i18n="nav_contact">Contact</a></li>
                <li><a href="<?php echo esc_url(\MP\Customizer\ResumeSetting::getResumeUrl()); ?>" class="mp-nav__link mp-nav__link--resume" target="_blank" rel="noopener noreferrer" data-i18n="nav_resume">Resume</a></li>
            </ul>
        </nav>

        <div class="mp-header__actions">
            <button type="button" class="mp-btn mp-btn--icon mp-btn--lang" id="mp-lang-toggle" aria-label="<?php esc_attr_e('Toggle language', MP_TEXT_DOMAIN); ?>" title="<?php esc_attr_e('Toggle language', MP_TEXT_DOMAIN); ?>">EN</button>
            <button type="button" class="mp-btn mp-btn--icon mp-btn--theme" id="mp-theme-toggle" aria-label="<?php esc_attr_e('Toggle dark/light mode', MP_TEXT_DOMAIN); ?>" title="<?php esc_attr_e('Toggle theme', MP_TEXT_DOMAIN); ?>">
                <span class="mp-theme-icon mp-theme-icon--dark" aria-hidden="true">☀</span>
                <span class="mp-theme-icon mp-theme-icon--light" aria-hidden="true">☽</span>
            </button>
            <button type="button" class="mp-btn mp-btn--icon mp-btn--burger" id="mp-burger" aria-expanded="false" aria-controls="mp-mobile-menu" aria-label="<?php esc_attr_e('Open menu', MP_TEXT_DOMAIN); ?>">
                <span class="mp-burger__bar"></span>
                <span class="mp-burger__bar"></span>
                <span class="mp-burger__bar"></span>
            </button>
        </div>
    </div>

    <nav class="mp-nav mp-nav--mobile" id="mp-mobile-menu" aria-label="<?php esc_attr_e('Mobile menu', MP_TEXT_DOMAIN); ?>" hidden>
        <ul class="mp-nav__list mp-nav__list--mobile">
            <li><a href="#about" class="mp-nav__link mp-mobile-close" data-i18n="nav_about">About</a></li>
            <li><a href="#skills" class="mp-nav__link mp-mobile-close" data-i18n="nav_skills">Skills</a></li>
            <li><a href="#projects" class="mp-nav__link mp-mobile-close" data-i18n="nav_projects">Projects</a></li>
            <li><a href="#contact" class="mp-nav__link mp-mobile-close" data-i18n="nav_contact">Contact</a></li>
            <li><a href="<?php echo esc_url(\MP\Customizer\ResumeSetting::getResumeUrl()); ?>" class="mp-nav__link mp-nav__link--resume mp-mobile-close" target="_blank" rel="noopener noreferrer" data-i18n="nav_resume">Resume</a></li>
            <li class="mp-nav__mobile-toggles">
                <button type="button" class="mp-btn mp-btn--lang" id="mp-lang-toggle-mobile">EN / FR</button>
                <button type="button" class="mp-btn mp-btn--theme" id="mp-theme-toggle-mobile" data-i18n="btn_theme">Theme</button>
            </li>
        </ul>
    </nav>
</header>

<main id="main" class="mp-main" role="main">
