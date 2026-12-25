<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kbo-outer kbo-matrix">
    <div class="kbo-channel">
        <?php echo kbo_page_top(array(array(kbo_crumb_name())), get_the_title(), kbo_post_lead()); ?>
        <article <?php post_class('kbo-module kbo-reading'); ?>>
            <div class="kbo-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kbo-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
