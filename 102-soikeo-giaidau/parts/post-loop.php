<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="skgd-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'skgd-pagerow')); ?>
        <?php else : ?>
            <section class="skgd-tray"><?php echo skgd_empty('Chưa có bài viết phù hợp.'); ?><div class="skgd-tray-middle"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : skgd_intro($args['intro']); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
