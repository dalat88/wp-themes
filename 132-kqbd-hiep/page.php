<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post(); ?>
<div class="kzhi-shellbox kzhi-mosaic">
    <div class="kzhi-channel">
        <?php echo kzhi_page_top(array(array(kzhi_crumb_name())), get_the_title(), kzhi_post_lead()); ?>
        <article <?php post_class('kzhi-pane kzhi-narrative'); ?>>
            <div class="kzhi-wording"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
        </article>
    </div>
    <aside class="kzhi-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
