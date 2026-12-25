<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kzho-container kzho-mosaic">
    <div class="kzho-listfeed">
        <?php echo kzho_page_top(array(array(kzho_crumb_name())), get_the_title(), kzho_post_lead()); ?>
        <article <?php post_class('kzho-pane kzho-longread'); ?>>
            <div class="kzho-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kzho-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
