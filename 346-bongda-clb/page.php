<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bzcl-casing bzcl-gridbox">
    <div class="bzcl-flow">
        <?php echo bzcl_page_top(array(array(bzcl_crumb_name())), get_the_title(), bzcl_post_lead()); ?>
        <article <?php post_class('bzcl-shelf bzcl-reading'); ?>>
            <div class="bzcl-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bzcl-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
