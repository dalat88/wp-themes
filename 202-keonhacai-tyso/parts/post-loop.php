<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knlv-container knlv-gridbox">
    <div class="knlv-flow">
        <?php echo knlv_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="knlv-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'knlv-pagerow')); ?>
        <?php else : ?>
            <section class="knlv-shelf"><?php echo knlv_empty('Chưa có bài viết phù hợp.'); ?><div class="knlv-shelf-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : knlv_intro($args['intro']); ?>
    </div>
    <aside class="knlv-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
