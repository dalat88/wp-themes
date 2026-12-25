<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gom-shellbox gom-mesh">
    <div class="gom-flow">
        <?php echo gom_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="gom-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="gom-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gom-paging')); ?>
        <?php else : ?>
            <section class="gom-unit"><?php echo gom_empty('Chưa có bài viết phù hợp.'); ?><div class="gom-unit-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gom_intro($args['intro']); ?>
    </div>
    <aside class="gom-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
