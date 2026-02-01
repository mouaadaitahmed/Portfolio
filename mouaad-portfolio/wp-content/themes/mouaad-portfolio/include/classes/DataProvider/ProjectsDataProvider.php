<?php

namespace MP\DataProvider;

use MP\Trait\UseSingleton;
use MP\Project\ProjectPostType;
use MP\Project\TechTaxonomy;

class ProjectsDataProvider
{
    use UseSingleton;

    public function getProjects(): array
    {
        $query = new \WP_Query([
            'post_type' => ProjectPostType::SLUG,
            'post_status' => 'publish',
            'posts_per_page' => 50,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $featured = [];
        $others = [];

        foreach ($query->posts as $post) {
            $item = $this->formatProject($post);
            if ($item['featured']) {
                $featured[] = $item;
            } else {
                $others[] = $item;
            }
        }

        return [
            'projects' => array_merge($featured, $others),
            'tech_terms' => $this->getTechTerms(),
            'has_projects' => !empty($featured) || !empty($others),
        ];
    }

    protected function formatProject(\WP_Post $post): array
    {
        $terms = get_the_terms($post->ID, TechTaxonomy::SLUG);
        $tech = [];
        if (is_array($terms)) {
            foreach ($terms as $term) {
                $tech[] = ['name' => $term->name, 'slug' => $term->slug];
            }
        }

        return [
            'id' => $post->ID,
            'title' => get_the_title($post),
            'excerpt' => get_the_excerpt($post),
            'permalink' => get_permalink($post),
            'thumbnail' => get_the_post_thumbnail_url($post, 'medium_large'),
            'demo_url' => get_post_meta($post->ID, '_mp_demo_url', true),
            'repo_url' => get_post_meta($post->ID, '_mp_repo_url', true),
            'featured' => (bool) get_post_meta($post->ID, '_mp_featured', true),
            'tech' => $tech,
        ];
    }

    protected function getTechTerms(): array
    {
        $terms = get_terms([
            'taxonomy' => TechTaxonomy::SLUG,
            'hide_empty' => true,
        ]);

        if (is_wp_error($terms)) {
            return [];
        }

        return array_map(fn ($t) => ['name' => $t->name, 'slug' => $t->slug], (array) $terms);
    }
}
