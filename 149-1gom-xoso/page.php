<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php echo goxs_page_top(array(array(goxs_crumb_name())), get_the_title(), goxs_post_lead()); ?>
        <article <?php post_class('goxs-slab goxs-reading'); ?>>
            <div class="goxs-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="goxs-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
