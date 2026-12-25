<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="bzvi-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bzvi-pagebar')); ?>
        <?php else : ?>
            <section class="bzvi-tray"><?php echo bzvi_empty('Chưa có bài viết phù hợp.'); ?><div class="bzvi-tray-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bzvi_intro($args['intro']); ?>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
