<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top(array(array(knah_crumb_name())), get_the_title(), knah_post_lead()); ?>
        <article <?php post_class('knah-shelf knah-narrative'); ?>>
            <div class="knah-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knah-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
