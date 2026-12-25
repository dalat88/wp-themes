<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(skkq_crumb_name())), get_the_title(), skkq_post_lead()); ?>
        <article <?php post_class('skkq-slab skkq-textbody'); ?>>
            <div class="skkq-passage"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
