<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gl-container gl-mosaic">
    <div class="gl-newsline">
        <?php echo gl_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="gl-unit gl-content"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="gl-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gl-leaves')); ?>
        <?php else : ?>
            <section class="gl-unit"><?php echo gl_empty('Chưa có bài viết phù hợp.'); ?><div class="gl-unit-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gl_intro($args['intro']); ?>
    </div>
    <aside class="gl-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
