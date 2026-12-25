<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_page_top(array(array(knc_crumb_name())), get_the_title(), knc_post_lead()); ?>
        <article <?php post_class('knc-compartment knc-reading'); ?>>
            <div class="knc-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knc-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
