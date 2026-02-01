<?php
$skillsConfig = (require MP_THEME_DIR . '/include/configs/skills-config.php');
$groups = $skillsConfig['groups'] ?? [];
?>
<section class="mp-skills mp-section" id="skills">
    <div class="mp-skills__inner mp-container">
        <h2 class="mp-section__title" data-i18n="skills_title">Skills</h2>
        <div class="mp-skills__groups">
            <?php foreach ($groups as $slug => $group) : ?>
                <div class="mp-skills__group">
                    <h3 class="mp-skills__group-title" data-i18n="<?php echo esc_attr($group['label_key'] ?? ''); ?>">
                        <?php echo esc_html(ucfirst($slug)); ?>
                    </h3>
                    <ul class="mp-skills__chips">
                        <?php foreach ($group['items'] ?? [] as $item) : ?>
                            <li class="mp-skill-chip"><?php echo esc_html($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
