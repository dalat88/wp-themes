<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kbh-outer kbh-mesh">
    <div class="kbh-flow">
        <?php echo kbh_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="kbh-unit kbh-content"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="kbh-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kbh-pagebar')); ?>
        <?php else : ?>
            <section class="kbh-unit"><?php echo kbh_empty('Chưa có bài viết phù hợp.'); ?><div class="kbh-unit-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kbh_intro($args['intro']); ?>
    </div>
    <aside class="kbh-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
