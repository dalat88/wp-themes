<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php echo kf_page_top(array(array(kf_crumb_name())), get_the_title(), kf_post_lead()); ?>
        <article <?php post_class('kf-container kf-read'); ?>>
            <div class="kf-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
