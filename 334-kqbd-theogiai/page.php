<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kztg-shellbox kztg-mesh">
    <div class="kztg-flow">
        <?php echo kztg_page_top(array(array(kztg_crumb_name())), get_the_title(), kztg_post_lead()); ?>
        <article <?php post_class('kztg-pane kztg-longread'); ?>>
            <div class="kztg-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kztg-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
