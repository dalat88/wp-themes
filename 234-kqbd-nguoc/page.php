<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kzng-casing kzng-mesh">
    <div class="kzng-roll">
        <?php echo kzng_page_top(array(array(kzng_crumb_name())), get_the_title(), kzng_post_lead()); ?>
        <article <?php post_class('kzng-sheet kzng-article'); ?>>
            <div class="kzng-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kzng-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
