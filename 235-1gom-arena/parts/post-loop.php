<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goar-holder goar-mesh">
    <div class="goar-roll">
        <?php echo goar_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="goar-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'goar-pagebar')); ?>
        <?php else : ?>
            <section class="goar-shelf"><?php echo goar_empty('Chưa có bài viết phù hợp.'); ?><div class="goar-shelf-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : goar_intro($args['intro']); ?>
    </div>
    <aside class="goar-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
