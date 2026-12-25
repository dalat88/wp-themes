<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gomx-casing gomx-gridbox">
    <div class="gomx-flow">
        <?php echo gomx_page_top(array(array(gomx_crumb_name())), get_the_title(), gomx_post_lead()); ?>
        <article <?php post_class('gomx-sheet gomx-longread'); ?>>
            <div class="gomx-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gomx-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
