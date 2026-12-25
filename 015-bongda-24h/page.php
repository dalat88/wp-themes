<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_page_top(array(array(bdhh_crumb_name())), get_the_title(), bdhh_post_lead()); ?>
        <article <?php post_class('bdhh-block bdhh-chronicle'); ?>>
            <div class="bdhh-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
