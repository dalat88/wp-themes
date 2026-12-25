<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array(skmw_crumb_name())), get_the_title(), skmw_post_lead()); ?>
        <article <?php post_class('skmw-frame skmw-textbody'); ?>>
            <div class="skmw-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
