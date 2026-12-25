<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gost-outer gost-matrix">
    <div class="gost-listfeed">
        <?php echo gost_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="gost-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gost-leaves')); ?>
        <?php else : ?>
            <section class="gost-unit"><?php echo gost_empty('Chưa có bài viết phù hợp.'); ?><div class="gost-unit-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gost_intro($args['intro']); ?>
    </div>
    <aside class="gost-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
