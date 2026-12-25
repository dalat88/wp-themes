<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gl-holder gl-mesh">
    <div class="gl-channel">
        <?php echo gl_page_top(array(array(gl_crumb_name())), get_the_title(), gl_post_lead()); ?>
        <article <?php post_class('gl-module gl-textbody'); ?>>
            <div class="gl-passage"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gl-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
