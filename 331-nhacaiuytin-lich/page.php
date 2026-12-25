<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array(utli_crumb_name())), get_the_title(), utli_post_lead()); ?>
        <article <?php post_class('utli-slab utli-chronicle'); ?>>
            <div class="utli-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
