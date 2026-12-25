<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array(ncp_crumb_name())), get_the_title(), ncp_post_lead()); ?>
        <article <?php post_class('ncp-pane ncp-textbody'); ?>>
            <div class="ncp-passage"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
