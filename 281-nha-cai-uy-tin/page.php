<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array(nct_crumb_name())), get_the_title(), nct_post_lead()); ?>
        <article <?php post_class('nct-module nct-narrative'); ?>>
            <div class="nct-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
