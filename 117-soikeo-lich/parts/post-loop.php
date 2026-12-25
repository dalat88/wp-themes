<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="skli-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'skli-pagebar')); ?>
        <?php else : ?>
            <section class="skli-tray"><?php echo skli_empty('Chưa có bài viết phù hợp.'); ?><div class="skli-tray-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : skli_intro($args['intro']); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
