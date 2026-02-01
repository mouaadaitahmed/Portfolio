<?php

namespace MP\Project;

use MP\Trait\UseSingleton;

class ProjectPostType
{
    use UseSingleton;

    public const SLUG = 'project';

    protected function __construct()
    {
        add_action('init', [$this, 'register']);
    }

    public function init(): void
    {
        // Already registered via init hook
    }

    public function register(): void
    {
        register_post_type(self::SLUG, [
            'labels' => [
                'name' => __('Projects', MP_TEXT_DOMAIN),
                'singular_name' => __('Project', MP_TEXT_DOMAIN),
                'add_new' => __('Add New', MP_TEXT_DOMAIN),
                'add_new_item' => __('Add New Project', MP_TEXT_DOMAIN),
                'edit_item' => __('Edit Project', MP_TEXT_DOMAIN),
                'view_item' => __('View Project', MP_TEXT_DOMAIN),
                'all_items' => __('All Projects', MP_TEXT_DOMAIN),
            ],
            'public' => true,
            'has_archive' => false,
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'menu_icon' => 'dashicons-portfolio',
            'show_in_rest' => true,
        ]);
    }
}
