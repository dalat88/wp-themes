<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top(array(array(kzna_crumb_name())), get_the_title(), kzna_post_lead()); ?>
        <article <?php post_class('kzna-shelf kzna-article'); ?>>
            <div class="kzna-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
