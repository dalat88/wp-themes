<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bdbh-outer bdbh-mosaic">
    <div class="bdbh-listfeed">
        <?php echo bdbh_page_top(array(array(bdbh_crumb_name())), get_the_title(), bdbh_post_lead()); ?>
        <article <?php post_class('bdbh-section bdbh-reading'); ?>>
            <div class="bdbh-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bdbh-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
