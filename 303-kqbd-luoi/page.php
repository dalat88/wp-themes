<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kzlu-envelope kzlu-mosaic">
    <div class="kzlu-flow">
        <?php echo kzlu_page_top(array(array(kzlu_crumb_name())), get_the_title(), kzlu_post_lead()); ?>
        <article <?php post_class('kzlu-sheet kzlu-chronicle'); ?>>
            <div class="kzlu-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kzlu-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
