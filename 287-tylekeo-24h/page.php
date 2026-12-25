<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="tlh-envelope tlh-matrix">
    <div class="tlh-roll">
        <?php echo tlh_page_top(array(array(tlh_crumb_name())), get_the_title(), tlh_post_lead()); ?>
        <article <?php post_class('tlh-tray tlh-chronicle'); ?>>
            <div class="tlh-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="tlh-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
