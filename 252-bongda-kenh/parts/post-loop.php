<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzke-container bzke-lattice">
    <div class="bzke-channel">
        <?php echo bzke_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="bzke-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bzke-pagelist')); ?>
        <?php else : ?>
            <section class="bzke-section"><?php echo bzke_empty('Chưa có bài viết phù hợp.'); ?><div class="bzke-section-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bzke_intro($args['intro']); ?>
    </div>
    <aside class="bzke-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
