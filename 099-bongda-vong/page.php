<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="bzvo-envelope bzvo-lattice">
    <div class="bzvo-roll">
        <?php echo bzvo_page_top(array(array(bzvo_crumb_name())), get_the_title(), bzvo_post_lead()); ?>
        <article <?php post_class('bzvo-sheet bzvo-textbody'); ?>>
            <div class="bzvo-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="bzvo-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
