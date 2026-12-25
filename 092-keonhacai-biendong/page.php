<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knbd-envelope knbd-mesh">
    <div class="knbd-roll">
        <?php echo knbd_page_top(array(array(knbd_crumb_name())), get_the_title(), knbd_post_lead()); ?>
        <article <?php post_class('knbd-module knbd-longread'); ?>>
            <div class="knbd-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knbd-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
