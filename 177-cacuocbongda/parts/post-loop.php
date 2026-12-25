<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ccb-casing ccb-mesh">
    <div class="ccb-listfeed">
        <?php echo ccb_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="ccb-sheet ccb-wording"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="ccb-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'ccb-pager')); ?>
        <?php else : ?>
            <section class="ccb-block"><?php echo ccb_empty('Chưa có bài viết phù hợp.'); ?><div class="ccb-block-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : ccb_intro($args['intro']); ?>
    </div>
    <aside class="ccb-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
