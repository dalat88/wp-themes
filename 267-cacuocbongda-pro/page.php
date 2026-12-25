<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(array(array(ccp_crumb_name())), get_the_title(), ccp_post_lead()); ?>
        <article <?php post_class('ccp-section ccp-textbody'); ?>>
            <div class="ccp-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
