<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="gom-shellbox gom-mesh">
    <div class="gom-flow">
        <?php echo gom_page_top(array(array(gom_crumb_name())), get_the_title(), gom_post_lead()); ?>
        <article <?php post_class('gom-unit gom-chronicle'); ?>>
            <div class="gom-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="gom-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
