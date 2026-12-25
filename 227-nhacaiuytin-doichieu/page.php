<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array(utdc_crumb_name())), get_the_title(), utdc_post_lead()); ?>
        <article <?php post_class('utdc-module utdc-textbody'); ?>>
            <div class="utdc-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
