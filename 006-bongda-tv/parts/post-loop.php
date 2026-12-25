<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdtv-casing bdtv-mosaic">
    <div class="bdtv-flow">
        <?php echo bdtv_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
        <div class="bdtv-slab bdtv-prose"><p><?php echo esc_html($args['category_copy']); ?></p></div>
    <?php endif; ?>
    <?php if (have_posts()) : ?>
            <div class="bdtv-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdtv-pagerow')); ?>
        <?php else : ?>
            <section class="bdtv-slab"><?php echo bdtv_empty('Chưa có bài viết phù hợp.'); ?><div class="bdtv-slab-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdtv_intro($args['intro']); ?>
    </div>
    <aside class="bdtv-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
