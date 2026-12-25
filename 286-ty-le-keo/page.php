<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="tyl-holder tyl-layout">
    <div class="tyl-listfeed">
        <?php echo tyl_page_top(array(array(tyl_crumb_name())), get_the_title(), tyl_post_lead()); ?>
        <article <?php post_class('tyl-unit tyl-article'); ?>>
            <div class="tyl-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="tyl-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
