<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(knl_crumb_name())), get_the_title(), knl_post_lead()); ?>
        <article <?php post_class('knl-unit knl-article'); ?>>
            <div class="knl-passage"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
