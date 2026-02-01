<?php

namespace MP\Project;

use MP\Trait\UseSingleton;

class ProjectMetaBox
{
    use UseSingleton;

    protected function __construct()
    {
        add_action('add_meta_boxes', [$this, 'add']);
        add_action('save_post_' . ProjectPostType::SLUG, [$this, 'save'], 10, 2);
    }

    public function init(): void
    {
        // Already hooked
    }

    public function add(): void
    {
        add_meta_box(
            'mp_project_details',
            __('Project Details', MP_TEXT_DOMAIN),
            [$this, 'render'],
            ProjectPostType::SLUG,
            'normal'
        );
    }

    public function render(\WP_Post $post): void
    {
        wp_nonce_field('mp_project_meta', 'mp_project_meta_nonce');

        $demoUrl = get_post_meta($post->ID, '_mp_demo_url', true);
        $repoUrl = get_post_meta($post->ID, '_mp_repo_url', true);
        $featured = (bool) get_post_meta($post->ID, '_mp_featured', true);

        ?>
        <p>
            <label><strong><?php esc_html_e('Demo URL', MP_TEXT_DOMAIN); ?></strong></label><br>
            <input type="url" name="mp_demo_url" value="<?php echo esc_attr($demoUrl); ?>" class="widefat" placeholder="https://">
        </p>
        <p>
            <label><strong><?php esc_html_e('Repo URL', MP_TEXT_DOMAIN); ?></strong></label><br>
            <input type="url" name="mp_repo_url" value="<?php echo esc_attr($repoUrl); ?>" class="widefat" placeholder="https://github.com/...">
        </p>
        <p>
            <label>
                <input type="checkbox" name="mp_featured" value="1" <?php checked($featured); ?>>
                <?php esc_html_e('Featured project', MP_TEXT_DOMAIN); ?>
            </label>
        </p>
        <?php
    }

    public function save(int $postId, \WP_Post $post): void
    {
        if (!isset($_POST['mp_project_meta_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mp_project_meta_nonce'])), 'mp_project_meta')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_post', $postId)) {
            return;
        }

        $demoUrl = isset($_POST['mp_demo_url']) ? esc_url_raw(wp_unslash($_POST['mp_demo_url'])) : '';
        $repoUrl = isset($_POST['mp_repo_url']) ? esc_url_raw(wp_unslash($_POST['mp_repo_url'])) : '';
        $featured = isset($_POST['mp_featured']) ? 1 : 0;

        update_post_meta($postId, '_mp_demo_url', $demoUrl);
        update_post_meta($postId, '_mp_repo_url', $repoUrl);
        update_post_meta($postId, '_mp_featured', $featured);
    }
}
