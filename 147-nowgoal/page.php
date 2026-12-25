<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array(nwg_crumb_name())), get_the_title(), nwg_post_lead()); ?>
        <article <?php post_class('nwg-shelf nwg-longread'); ?>>
            <div class="nwg-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
