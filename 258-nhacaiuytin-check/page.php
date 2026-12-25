<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array(ncc_crumb_name())), get_the_title(), ncc_post_lead()); ?>
        <article <?php post_class('ncc-pane ncc-narrative'); ?>>
            <div class="ncc-passage"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
