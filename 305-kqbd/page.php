<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(kqb_crumb_name())), get_the_title(), kqb_post_lead()); ?>
        <article <?php post_class('kqb-shelf kqb-reading'); ?>>
            <div class="kqb-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
