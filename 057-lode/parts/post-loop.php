<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="lde-casing lde-lattice">
    <div class="lde-flow">
        <?php echo lde_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
            <div class="lde-section lde-content"><p><?php echo esc_html($args['category_copy']); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="lde-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'lde-leaves')); ?>
        <?php else : ?>
            <section class="lde-section"><?php echo lde_empty('Chưa có bài viết phù hợp.'); ?><div class="lde-section-middle"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : lde_intro($args['intro']); ?>
    </div>
    <aside class="lde-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
