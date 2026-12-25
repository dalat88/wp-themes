<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="md-envelope md-mosaic">
    <div class="md-listfeed">
        <?php echo md_page_top(array(array(md_crumb_name())), get_the_title(), md_post_lead()); ?>
        <article <?php post_class('md-frame md-article'); ?>>
            <div class="md-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="md-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
