<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php echo gosc_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="gosc-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gosc-pager')); ?>
        <?php else : ?>
            <section class="gosc-unit"><?php echo gosc_empty('Chưa có bài viết phù hợp.'); ?><div class="gosc-unit-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gosc_intro($args['intro']); ?>
    </div>
    <aside class="gosc-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
