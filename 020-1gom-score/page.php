<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php echo gosc_page_top(array(array(gosc_crumb_name())), get_the_title(), gosc_post_lead()); ?>
        <article <?php post_class('gosc-unit gosc-article'); ?>>
            <div class="gosc-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gosc-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
