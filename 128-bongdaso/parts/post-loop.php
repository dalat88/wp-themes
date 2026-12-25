<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bds-container bds-layout">
    <div class="bds-roll">
        <?php echo bds_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="bds-module bds-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="bds-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bds-paging')); ?>
        <?php else : ?>
            <section class="bds-block"><?php echo bds_empty('Chưa có bài viết phù hợp.'); ?><div class="bds-block-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bds_intro($args['intro']); ?>
    </div>
    <aside class="bds-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
