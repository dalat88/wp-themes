<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gml-container gml-matrix">
    <div class="gml-listfeed">
        <?php echo gml_page_top(array(array(gml_crumb_name())), get_the_title(), gml_post_lead()); ?>
        <article <?php post_class('gml-pane gml-narrative'); ?>>
            <div class="gml-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gml-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
