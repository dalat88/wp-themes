<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gotv-container gotv-mosaic">
    <div class="gotv-listfeed">
        <?php echo gotv_page_top(array(array(gotv_crumb_name())), get_the_title(), gotv_post_lead()); ?>
        <article <?php post_class('gotv-bay gotv-narrative'); ?>>
            <div class="gotv-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gotv-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
