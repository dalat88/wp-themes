<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kqb-outer kqb-gridbox">
    <div class="kqb-flow">
        <?php echo kqb_page_top(array(array(kqb_crumb_name())), get_the_title(), kqb_post_lead()); ?>
        <article <?php post_class('kqb-bay kqb-reading'); ?>>
            <div class="kqb-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kqb-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
