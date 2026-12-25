<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdli-shellbox bdli-gridbox">
    <div class="bdli-flow">
        <?php echo bdli_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
            <div class="bdli-sheet bdli-passage"><p><?php echo esc_html($args['category_copy']); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="bdli-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdli-pager')); ?>
        <?php else : ?>
            <section class="bdli-sheet"><?php echo bdli_empty('Chưa có bài viết phù hợp.'); ?><div class="bdli-sheet-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdli_intro($args['intro']); ?>
    </div>
    <aside class="bdli-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
