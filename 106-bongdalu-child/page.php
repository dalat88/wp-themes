<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bdl-shellbox bdl-layout">
    <div class="bdl-channel">
        <?php echo bdl_page_top(array(array(bdl_crumb_name())), get_the_title(), bdl_post_lead()); ?>
        <article <?php post_class('bdl-shelf bdl-longread'); ?>>
            <div class="bdl-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bdl-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
