<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gost-outer gost-matrix">
    <div class="gost-listfeed">
        <?php echo gost_page_top(array(array(gost_crumb_name())), get_the_title(), gost_post_lead()); ?>
        <article <?php post_class('gost-unit gost-textbody'); ?>>
            <div class="gost-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gost-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
