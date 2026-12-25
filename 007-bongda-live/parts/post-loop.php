<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdlv-container bdlv-mesh">
    <div class="bdlv-channel">
        <?php echo bdlv_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
        <div class="bdlv-module bdlv-content"><p><?php echo esc_html($args['category_copy']); ?></p></div>
    <?php endif; ?>
    <?php if (have_posts()) : ?>
            <div class="bdlv-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdlv-pagerow')); ?>
        <?php else : ?>
            <section class="bdlv-module"><?php echo bdlv_empty('Chưa có bài viết phù hợp.'); ?><div class="bdlv-module-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdlv_intro($args['intro']); ?>
    </div>
    <aside class="bdlv-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
