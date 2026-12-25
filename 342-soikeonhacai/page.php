<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array(skn_crumb_name())), get_the_title(), skn_post_lead()); ?>
        <article <?php post_class('skn-module skn-longread'); ?>>
            <div class="skn-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
