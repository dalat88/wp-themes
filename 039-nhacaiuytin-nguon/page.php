<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array(utng_crumb_name())), get_the_title(), utng_post_lead()); ?>
        <article <?php post_class('utng-tray utng-narrative'); ?>>
            <div class="utng-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
