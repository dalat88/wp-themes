<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array(mcn_crumb_name())), get_the_title(), mcn_post_lead()); ?>
        <article <?php post_class('mcn-frame mcn-longread'); ?>>
            <div class="mcn-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
