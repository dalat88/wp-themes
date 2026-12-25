<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kngd-outer kngd-gridbox">
    <div class="kngd-listfeed">
        <?php echo kngd_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="kngd-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kngd-pager')); ?>
        <?php else : ?>
            <section class="kngd-unit"><?php echo kngd_empty('Chưa có bài viết phù hợp.'); ?><div class="kngd-unit-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kngd_intro($args['intro']); ?>
    </div>
    <aside class="kngd-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
