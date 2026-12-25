<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="xlc-envelope xlc-lattice">
    <div class="xlc-newsline">
        <?php echo xlc_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="xlc-bay xlc-writing"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="xlc-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'xlc-pager')); ?>
        <?php else : ?>
            <section class="xlc-bay"><?php echo xlc_empty('Chưa có bài viết phù hợp.'); ?><div class="xlc-bay-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : xlc_intro($args['intro']); ?>
    </div>
    <aside class="xlc-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
