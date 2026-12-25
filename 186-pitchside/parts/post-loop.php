<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ps-container ps-layout">
    <div class="ps-newsline">
        <?php echo ps_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="ps-sheet ps-wording"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="ps-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'ps-pager')); ?>
        <?php else : ?>
            <section class="ps-sheet"><?php echo ps_empty('Chưa có bài viết phù hợp.'); ?><div class="ps-sheet-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : ps_intro($args['intro']); ?>
    </div>
    <aside class="ps-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
