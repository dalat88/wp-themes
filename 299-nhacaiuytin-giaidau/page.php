<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array(utgd_crumb_name())), get_the_title(), utgd_post_lead()); ?>
        <article <?php post_class('utgd-slab utgd-chronicle'); ?>>
            <div class="utgd-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
