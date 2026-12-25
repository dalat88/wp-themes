<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knp-shellbox knp-gridbox">
    <div class="knp-channel">
        <?php echo knp_page_top(array(array(knp_crumb_name())), get_the_title(), knp_post_lead()); ?>
        <article <?php post_class('knp-shelf knp-textbody'); ?>>
            <div class="knp-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knp-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
