<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top(array(array(bzvi_crumb_name())), get_the_title(), bzvi_post_lead()); ?>
        <article <?php post_class('bzvi-tray bzvi-article'); ?>>
            <div class="bzvi-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
