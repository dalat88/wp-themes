<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bznh-casing bznh-gridbox">
    <div class="bznh-channel">
        <?php echo bznh_page_top(array(array(bznh_crumb_name())), get_the_title(), bznh_post_lead()); ?>
        <article <?php post_class('bznh-section bznh-reading'); ?>>
            <div class="bznh-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bznh-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
