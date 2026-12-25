<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php echo blu_page_top(array(array(blu_crumb_name())), get_the_title(), blu_post_lead()); ?>
        <article <?php post_class('blu-module blu-article'); ?>>
            <div class="blu-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="blu-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
