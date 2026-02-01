<?php

get_header();

?>
<article class="mp-page">
    <div class="mp-container">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                the_content();
            }
        } else {
            echo '<p>' . esc_html__('No content found.', MP_TEXT_DOMAIN) . '</p>';
        }
        ?>
    </div>
</article>
<?php

get_footer();
