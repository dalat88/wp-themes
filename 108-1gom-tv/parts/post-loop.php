<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gotv-container gotv-mosaic">
    <div class="gotv-listfeed">
        <?php echo gotv_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="gotv-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gotv-leaves')); ?>
        <?php else : ?>
            <section class="gotv-bay"><?php echo gotv_empty('Chưa có bài viết phù hợp.'); ?><div class="gotv-bay-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gotv_intro($args['intro']); ?>
    </div>
    <aside class="gotv-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
