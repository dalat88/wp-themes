<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array(tls_crumb_name())), get_the_title(), tls_post_lead()); ?>
        <article <?php post_class('tls-tray tls-longread'); ?>>
            <div class="tls-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
