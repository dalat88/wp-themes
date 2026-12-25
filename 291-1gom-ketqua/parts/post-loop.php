<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gokq-casing gokq-layout">
    <div class="gokq-flow">
        <?php echo gokq_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="gokq-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gokq-leaves')); ?>
        <?php else : ?>
            <section class="gokq-bay"><?php echo gokq_empty('Chưa có bài viết phù hợp.'); ?><div class="gokq-bay-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gokq_intro($args['intro']); ?>
    </div>
    <aside class="gokq-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
