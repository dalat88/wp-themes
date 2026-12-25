<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top(array(array(kzhn_crumb_name())), get_the_title(), kzhn_post_lead()); ?>
        <article <?php post_class('kzhn-bay kzhn-reading'); ?>>
            <div class="kzhn-passage"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
