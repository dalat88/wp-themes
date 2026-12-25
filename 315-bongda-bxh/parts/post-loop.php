<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdbh-shellbox bdbh-layout">
    <div class="bdbh-flow">
        <?php echo bdbh_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="bdbh-writing"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="bdbh-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdbh-pagerow')); ?>
        <?php else : ?>
            <section class="bdbh-tray"><?php echo bdbh_empty('Chưa có bài viết phù hợp.'); ?><div class="bdbh-tray-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdbh_intro($args['intro']); ?>
    </div>
    <aside class="bdbh-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
