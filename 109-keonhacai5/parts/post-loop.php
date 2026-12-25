<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knm-container knm-layout">
    <div class="knm-newsline">
        <?php echo knm_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="knm-module knm-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="knm-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'knm-pagelist')); ?>
        <?php else : ?>
            <section class="knm-tray"><?php echo knm_empty('Chưa có bài viết phù hợp.'); ?><div class="knm-tray-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : knm_intro($args['intro']); ?>
    </div>
    <aside class="knm-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
