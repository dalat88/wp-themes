<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ccp-container ccp-mesh">
    <div class="ccp-flow">
        <?php echo ccp_page_top(array(array(ccp_crumb_name())), get_the_title(), ccp_post_lead()); ?>
        <article <?php post_class('ccp-tray ccp-textbody'); ?>>
            <div class="ccp-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ccp-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
