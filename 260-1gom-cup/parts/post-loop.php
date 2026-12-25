<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gocu-envelope gocu-lattice">
    <div class="gocu-roll">
        <?php echo gocu_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="gocu-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gocu-pagebar')); ?>
        <?php else : ?>
            <section class="gocu-block"><?php echo gocu_empty('Chưa có bài viết phù hợp.'); ?><div class="gocu-block-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gocu_intro($args['intro']); ?>
    </div>
    <aside class="gocu-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
