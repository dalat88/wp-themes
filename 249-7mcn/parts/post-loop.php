<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="mcn-outer mcn-layout">
    <div class="mcn-flow">
        <?php echo mcn_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="mcn-slab mcn-passage"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="mcn-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'mcn-pagerow')); ?>
        <?php else : ?>
            <section class="mcn-slab"><?php echo mcn_empty('Chưa có bài viết phù hợp.'); ?><div class="mcn-slab-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : mcn_intro($args['intro']); ?>
    </div>
    <aside class="mcn-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
