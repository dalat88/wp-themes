<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array(kbl_crumb_name())), get_the_title(), kbl_post_lead()); ?>
        <article <?php post_class('kbl-tray kbl-longread'); ?>>
            <div class="kbl-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
