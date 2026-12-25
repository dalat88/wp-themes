<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="knah-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'knah-pagerow')); ?>
        <?php else : ?>
            <section class="knah-shelf"><?php echo knah_empty('Chưa có bài viết phù hợp.'); ?><div class="knah-shelf-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : knah_intro($args['intro']); ?>
    </div>
    <aside class="knah-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
