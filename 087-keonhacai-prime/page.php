<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knpr-shellbox knpr-lattice">
    <div class="knpr-newsline">
        <?php echo knpr_page_top(array(array(knpr_crumb_name())), get_the_title(), knpr_post_lead()); ?>
        <article <?php post_class('knpr-slab knpr-narrative'); ?>>
            <div class="knpr-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knpr-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
