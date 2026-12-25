<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array(tlp_crumb_name())), get_the_title(), tlp_post_lead()); ?>
        <article <?php post_class('tlp-pane tlp-textbody'); ?>>
            <div class="tlp-writing"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
