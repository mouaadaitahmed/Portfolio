<?php

$config = mp_get_site_config();
$resumeUrl = \MP\Customizer\ResumeSetting::getResumeUrl();
$callUrl = $config['call_url'] ?? '#contact';

?>
<section class="mp-hero" id="hero">
    <div class="mp-hero__inner mp-container">
        <h1 class="mp-hero__title" data-i18n="hero_name">Mouaad Ait Ahmed Ouhamou</h1>
        <p class="mp-hero__subtitle" data-i18n="hero_subtitle">Web Developer • WordPress / PHP</p>
        <div class="mp-hero__ctas">
            <a href="<?php echo esc_url($callUrl); ?>" class="mp-btn mp-btn--primary mp-hero__cta" data-i18n="hero_cta_book">Book a Call</a>
            <a href="<?php echo esc_url($resumeUrl); ?>" class="mp-btn mp-btn--secondary mp-hero__cta" target="_blank" rel="noopener noreferrer" data-i18n="hero_cta_resume">Download Resume</a>
        </div>
    </div>
</section>
