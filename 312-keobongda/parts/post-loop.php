<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="kbo-passage"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="kbo-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kbo-pagelist')); ?>
        <?php else : ?>
            <section class="kbo-unit"><?php echo kbo_empty('Chưa có bài viết phù hợp.'); ?><div class="kbo-unit-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kbo_intro($args['intro']); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
