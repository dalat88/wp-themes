<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array(kql_crumb_name())), get_the_title(), kql_post_lead()); ?>
        <article <?php post_class('kql-slab kql-narrative'); ?>>
            <div class="kql-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
