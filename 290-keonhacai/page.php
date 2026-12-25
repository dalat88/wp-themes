<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knc-holder knc-mosaic">
    <div class="knc-roll">
        <?php echo knc_page_top(array(array(knc_crumb_name())), get_the_title(), knc_post_lead()); ?>
        <article <?php post_class('knc-bay knc-reading'); ?>>
            <div class="knc-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knc-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
