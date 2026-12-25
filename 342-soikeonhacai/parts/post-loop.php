<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skn-outer skn-mesh">
    <div class="skn-listfeed">
        <?php echo skn_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="skn-passage"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="skn-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'skn-pagelist')); ?>
        <?php else : ?>
            <section class="skn-unit"><?php echo skn_empty('Chưa có bài viết phù hợp.'); ?><div class="skn-unit-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : skn_intro($args['intro']); ?>
    </div>
    <aside class="skn-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
