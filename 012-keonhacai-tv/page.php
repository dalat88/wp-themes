<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(knt_crumb_name())), get_the_title(), knt_post_lead()); ?>
        <article <?php post_class('knt-bay knt-longread'); ?>>
            <div class="knt-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
