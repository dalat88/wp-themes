<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bdvn-shellbox bdvn-lattice">
    <div class="bdvn-newsline">
        <?php echo bdvn_page_top(array(array(bdvn_crumb_name())), get_the_title(), bdvn_post_lead()); ?>
        <article <?php post_class('bdvn-slab bdvn-article'); ?>>
            <div class="bdvn-prose"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bdvn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
