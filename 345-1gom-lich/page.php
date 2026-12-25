<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php echo goli_page_top(array(array(goli_crumb_name())), get_the_title(), goli_post_lead()); ?>
        <article <?php post_class('goli-block goli-chronicle'); ?>>
            <div class="goli-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="goli-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
