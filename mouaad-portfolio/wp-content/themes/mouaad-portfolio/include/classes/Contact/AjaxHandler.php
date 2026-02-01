<?php

namespace MP\Contact;

use MP\Trait\UseSingleton;

class AjaxHandler
{
    use UseSingleton;

    public const ACTION = 'portfolio_contact';

    protected function __construct()
    {
        add_action('wp_ajax_' . self::ACTION, [$this, 'handle']);
        add_action('wp_ajax_nopriv_' . self::ACTION, [$this, 'handle']);
    }

    public function init(): void
    {
        // Already hooked
    }

    public function handle(): void
    {
        check_ajax_referer('mp_contact_nonce', 'nonce');

        $honeypot = isset($_POST['mp_website']) ? sanitize_text_field(wp_unslash($_POST['mp_website'])) : '';
        if ($honeypot !== '') {
            wp_send_json_error(['message' => __('Invalid submission.', MP_TEXT_DOMAIN)]);
        }

        $name = isset($_POST['mp_name']) ? sanitize_text_field(wp_unslash($_POST['mp_name'])) : '';
        $email = isset($_POST['mp_email']) ? sanitize_email(wp_unslash($_POST['mp_email'])) : '';
        $message = isset($_POST['mp_message']) ? sanitize_textarea_field(wp_unslash($_POST['mp_message'])) : '';

        $errors = [];
        if (strlen($name) < 2) {
            $errors[] = __('Name must be at least 2 characters.', MP_TEXT_DOMAIN);
        }
        if (!is_email($email)) {
            $errors[] = __('Valid email required.', MP_TEXT_DOMAIN);
        }
        if (strlen($message) < 10) {
            $errors[] = __('Message must be at least 10 characters.', MP_TEXT_DOMAIN);
        }

        if (!empty($errors)) {
            wp_send_json_error(['message' => implode(' ', $errors)]);
        }

        $to = get_option('admin_email');
        $subject = sprintf('[%s] %s', get_bloginfo('name'), __('Contact form submission', MP_TEXT_DOMAIN));
        $body = sprintf(
            "Name: %s\nEmail: %s\n\nMessage:\n%s",
            $name,
            $email,
            $message
        );
        $headers = ['Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email];

        $sent = wp_mail($to, $subject, $body, $headers);

        if ($sent) {
            wp_send_json_success(['message' => __('Thank you! Your message has been sent.', MP_TEXT_DOMAIN)]);
        } else {
            wp_send_json_error(['message' => __('Sorry, the message could not be sent. Please try again.', MP_TEXT_DOMAIN)]);
        }
    }
}
