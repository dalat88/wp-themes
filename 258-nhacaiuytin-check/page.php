<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="ncc-holder ncc-matrix">
    <div class="ncc-roll">
        <?php echo ncc_page_top(array(array(ncc_crumb_name())), get_the_title(), ncc_post_lead()); ?>
        <article <?php post_class('ncc-block ncc-narrative'); ?>>
            <div class="ncc-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="ncc-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
