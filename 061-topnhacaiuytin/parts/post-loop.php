<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
            <div class="tnu-shelf tnu-passage"><p><?php echo esc_html($args['category_copy']); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="tnu-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'tnu-paging')); ?>
        <?php else : ?>
            <section class="tnu-shelf"><?php echo tnu_empty('Chưa có bài viết phù hợp.'); ?><div class="tnu-shelf-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : tnu_intro($args['intro']); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
