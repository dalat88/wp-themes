<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bzsa-envelope bzsa-layout">
    <div class="bzsa-flow">
        <?php echo bzsa_page_top(array(array(bzsa_crumb_name())), get_the_title(), bzsa_post_lead()); ?>
        <article <?php post_class('bzsa-block bzsa-article'); ?>>
            <div class="bzsa-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bzsa-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
