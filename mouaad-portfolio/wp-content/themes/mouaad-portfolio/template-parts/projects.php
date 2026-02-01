<?php
use MP\DataProvider\ProjectsDataProvider;

$data = ProjectsDataProvider::instance()->getProjects();
$projects = $data['projects'];
$techTerms = $data['tech_terms'];
$hasProjects = $data['has_projects'];
?>
<section class="mp-projects mp-section" id="projects">
    <div class="mp-projects__inner mp-container">
        <h2 class="mp-section__title" data-i18n="projects_title">Projects</h2>

        <?php if ($hasProjects) : ?>
            <div class="mp-projects__filter" role="group" aria-label="Filter by tech">
                <button type="button" class="mp-filter-chip mp-filter-chip--active" data-filter="all" data-i18n="projects_filter_all">All</button>
                <?php foreach ($techTerms as $term) : ?>
                    <button type="button" class="mp-filter-chip" data-filter="<?php echo esc_attr($term['slug']); ?>"><?php echo esc_html($term['name']); ?></button>
                <?php endforeach; ?>
            </div>

            <ul class="mp-projects__grid" role="list">
                <?php foreach ($projects as $project) : ?>
                    <?php
                    $techSlugs = array_column($project['tech'], 'slug');
                    ?>
                    <li class="mp-project-card-wrapper" data-tech="<?php echo esc_attr(implode(' ', $techSlugs)); ?>">
                        <?php get_template_part('template-parts/project-card', null, ['project' => $project]); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <div class="mp-projects__empty" data-i18n="projects_empty">Projects coming soon…</div>
        <?php endif; ?>
    </div>
</section>
