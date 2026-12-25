<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knkq-envelope knkq-lattice">
    <div class="knkq-flow">
        <?php echo knkq_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="knkq-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'knkq-pagebar')); ?>
        <?php else : ?>
            <section class="knkq-slab"><?php echo knkq_empty('Chưa có bài viết phù hợp.'); ?><div class="knkq-slab-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : knkq_intro($args['intro']); ?>
    </div>
    <aside class="knkq-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
