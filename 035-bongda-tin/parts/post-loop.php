<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdtn-casing bdtn-gridbox">
    <div class="bdtn-channel">
        <?php echo bdtn_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
            <div class="bdtn-frame bdtn-prose"><p><?php echo esc_html($args['category_copy']); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="bdtn-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdtn-paging')); ?>
        <?php else : ?>
            <section class="bdtn-frame"><?php echo bdtn_empty('Chưa có bài viết phù hợp.'); ?><div class="bdtn-frame-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdtn_intro($args['intro']); ?>
    </div>
    <aside class="bdtn-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
