<?php

namespace MP\Project;

use MP\Trait\UseSingleton;

class TechTaxonomy
{
    use UseSingleton;

    public const SLUG = 'tech';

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
        register_taxonomy(self::SLUG, ProjectPostType::SLUG, [
            'labels' => [
                'name' => __('Tech Stack', MP_TEXT_DOMAIN),
                'singular_name' => __('Tech', MP_TEXT_DOMAIN),
                'search_items' => __('Search Tech', MP_TEXT_DOMAIN),
                'all_items' => __('All Tech', MP_TEXT_DOMAIN),
                'edit_item' => __('Edit Tech', MP_TEXT_DOMAIN),
                'add_new_item' => __('Add New Tech', MP_TEXT_DOMAIN),
            ],
            'hierarchical' => true,
            'show_in_rest' => true,
        ]);
    }
}
