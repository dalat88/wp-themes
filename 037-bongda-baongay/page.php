<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top(array(array(bzba_crumb_name())), get_the_title(), bzba_post_lead()); ?>
        <article <?php post_class('bzba-module bzba-narrative'); ?>>
            <div class="bzba-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
