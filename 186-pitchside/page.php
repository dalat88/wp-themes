<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ps-holder ps-mosaic">
    <div class="ps-channel">
        <?php echo ps_page_top(array(array(ps_crumb_name())), get_the_title(), ps_post_lead()); ?>
        <article <?php post_class('ps-slab ps-narrative'); ?>>
            <div class="ps-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ps-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
