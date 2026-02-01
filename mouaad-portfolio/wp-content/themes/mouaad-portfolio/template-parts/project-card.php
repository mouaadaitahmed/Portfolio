<?php

$project = $args['project'] ?? [];
if (empty($project)) {
    return;
}

$title = $project['title'] ?? '';
$excerpt = $project['excerpt'] ?? '';
$thumbnail = $project['thumbnail'] ?? '';
$demoUrl = $project['demo_url'] ?? '';
$repoUrl = $project['repo_url'] ?? '';
$featured = $project['featured'] ?? false;
$tech = $project['tech'] ?? [];

?>
<article class="mp-project-card <?php echo $featured ? 'mp-project-card--featured' : ''; ?>">
    <?php if ($thumbnail) : ?>
        <div class="mp-project-card__img-wrap">
            <img src="<?php echo esc_url($thumbnail); ?>" alt="" class="mp-project-card__img" loading="lazy">
        </div>
    <?php endif; ?>
    <div class="mp-project-card__body">
        <h3 class="mp-project-card__title"><?php echo esc_html($title); ?></h3>
        <?php if ($excerpt) : ?>
            <p class="mp-project-card__excerpt"><?php echo esc_html($excerpt); ?></p>
        <?php endif; ?>
        <?php if (!empty($tech)) : ?>
            <ul class="mp-project-card__tech" role="list">
                <?php foreach ($tech as $t) : ?>
                    <li class="mp-project-card__tech-tag"><?php echo esc_html($t['name']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div class="mp-project-card__links">
            <?php if ($demoUrl) : ?>
                <a href="<?php echo esc_url($demoUrl); ?>" class="mp-project-card__link" target="_blank" rel="noopener noreferrer" data-i18n="project_demo">Demo</a>
            <?php endif; ?>
            <?php if ($repoUrl) : ?>
                <a href="<?php echo esc_url($repoUrl); ?>" class="mp-project-card__link" target="_blank" rel="noopener noreferrer" data-i18n="project_repo">Repo</a>
            <?php endif; ?>
        </div>
    </div>
</article>
