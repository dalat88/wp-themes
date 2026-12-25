<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="md-outer md-layout">
    <div class="md-flow">
        <?php echo md_page_top(array(array(md_crumb_name())), get_the_title(), md_post_lead()); ?>
        <article <?php post_class('md-slab md-article'); ?>>
            <div class="md-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="md-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
