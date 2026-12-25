<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ncu-outer ncu-mesh">
    <div class="ncu-listfeed">
        <?php echo ncu_page_top(array(array(ncu_crumb_name())), get_the_title(), ncu_post_lead()); ?>
        <article <?php post_class('ncu-pane ncu-textbody'); ?>>
            <div class="ncu-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ncu-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
