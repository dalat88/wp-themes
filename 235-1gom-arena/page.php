<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="goar-holder goar-mesh">
    <div class="goar-roll">
        <?php echo goar_page_top(array(array(goar_crumb_name())), get_the_title(), goar_post_lead()); ?>
        <article <?php post_class('goar-shelf goar-reading'); ?>>
            <div class="goar-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="goar-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
