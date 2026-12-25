<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knk-container knk-gridbox">
    <div class="knk-flow">
        <?php echo knk_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="knk-pane knk-content"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="knk-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'knk-leaves')); ?>
        <?php else : ?>
            <section class="knk-pane"><?php echo knk_empty('Chưa có bài viết phù hợp.'); ?><div class="knk-pane-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : knk_intro($args['intro']); ?>
    </div>
    <aside class="knk-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
