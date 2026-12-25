<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knou-container knou-mesh">
    <div class="knou-roll">
        <?php echo knou_page_top(array(array(knou_crumb_name())), get_the_title(), knou_post_lead()); ?>
        <article <?php post_class('knou-tray knou-chronicle'); ?>>
            <div class="knou-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knou-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
