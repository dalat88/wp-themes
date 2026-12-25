<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bdkq-casing bdkq-matrix">
    <div class="bdkq-flow">
        <?php echo bdkq_page_top(array(array(bdkq_crumb_name())), get_the_title(), bdkq_post_lead()); ?>
        <article <?php post_class('bdkq-shelf bdkq-article'); ?>>
            <div class="bdkq-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bdkq-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
