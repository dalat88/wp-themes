<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array(kni_crumb_name())), get_the_title(), kni_post_lead()); ?>
        <article <?php post_class('kni-pane kni-reading'); ?>>
            <div class="kni-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
