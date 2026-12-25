<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="lde-casing lde-lattice">
    <div class="lde-flow">
        <?php echo lde_page_top(array(array(lde_crumb_name())), get_the_title(), lde_post_lead()); ?>
        <article <?php post_class('lde-section lde-chronicle'); ?>>
            <div class="lde-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="lde-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
