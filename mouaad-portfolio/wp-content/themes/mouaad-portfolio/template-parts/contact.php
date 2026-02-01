<?php

$config = mp_get_site_config();
$social = $config['social_links'] ?? [];
$email = $social['email'] ?? get_option('admin_email');

?>
<section class="mp-contact mp-section" id="contact">
    <div class="mp-contact__inner mp-container">
        <h2 class="mp-section__title" data-i18n="contact_title">Contact</h2>

        <div class="mp-contact__grid">
            <div class="mp-contact__form-wrap">
                <form class="mp-contact-form" id="mp-contact-form" novalidate>
                    <input type="hidden" name="action" value="<?php echo esc_attr(\MP\Contact\AjaxHandler::ACTION); ?>">
                    <input type="text" name="mp_website" class="mp-contact-form__honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <label for="mp-name" class="mp-contact-form__label">
                        <span data-i18n="contact_name">Name</span>
                        <input type="text" id="mp-name" name="mp_name" class="mp-contact-form__input" required minlength="2" autocomplete="name">
                    </label>

                    <label for="mp-email" class="mp-contact-form__label">
                        <span data-i18n="contact_email">Email</span>
                        <input type="email" id="mp-email" name="mp_email" class="mp-contact-form__input" required autocomplete="email">
                    </label>

                    <label for="mp-message" class="mp-contact-form__label">
                        <span data-i18n="contact_message">Message</span>
                        <textarea id="mp-message" name="mp_message" class="mp-contact-form__input mp-contact-form__textarea" required minlength="10" rows="5"></textarea>
                    </label>

                    <div class="mp-contact-form__result" id="mp-contact-result" role="status" aria-live="polite" hidden></div>

                    <button type="submit" class="mp-btn mp-btn--primary mp-contact-form__submit" data-i18n="contact_submit">Send Message</button>
                </form>
            </div>

            <div class="mp-contact__info">
                <p class="mp-contact__email">
                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                </p>
                <ul class="mp-contact__social" role="list">
                    <?php if (!empty($social['github'])) : ?>
                        <li><a href="<?php echo esc_url($social['github']); ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub">GitHub</a></li>
                    <?php endif; ?>
                    <?php if (!empty($social['linkedin'])) : ?>
                        <li><a href="<?php echo esc_url($social['linkedin']); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">LinkedIn</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
