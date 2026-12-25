<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kbh-outer kbh-mesh">
    <div class="kbh-flow">
        <?php echo kbh_page_top(array(array(kbh_crumb_name())), get_the_title(), kbh_post_lead()); ?>
        <article <?php post_class('kbh-unit kbh-narrative'); ?>>
            <div class="kbh-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kbh-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
