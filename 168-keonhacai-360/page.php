<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knts-outer knts-mesh">
    <div class="knts-flow">
        <?php echo knts_page_top(array(array(knts_crumb_name())), get_the_title(), knts_post_lead()); ?>
        <article <?php post_class('knts-shelf knts-textbody'); ?>>
            <div class="knts-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knts-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
