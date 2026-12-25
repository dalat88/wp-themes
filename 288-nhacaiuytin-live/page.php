<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array(utlv_crumb_name())), get_the_title(), utlv_post_lead()); ?>
        <article <?php post_class('utlv-unit utlv-reading'); ?>>
            <div class="utlv-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
