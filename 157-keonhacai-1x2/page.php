<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knmw-outer knmw-layout">
    <div class="knmw-listfeed">
        <?php echo knmw_page_top(array(array(knmw_crumb_name())), get_the_title(), knmw_post_lead()); ?>
        <article <?php post_class('knmw-slab knmw-longread'); ?>>
            <div class="knmw-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knmw-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
