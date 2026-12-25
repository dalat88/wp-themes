<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ft-envelope ft-mosaic">
    <div class="ft-flow">
        <?php echo ft_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="ft-module ft-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="ft-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'ft-pagelist')); ?>
        <?php else : ?>
            <section class="ft-pane"><?php echo ft_empty('Chưa có bài viết phù hợp.'); ?><div class="ft-pane-middle"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : ft_intro($args['intro']); ?>
    </div>
    <aside class="ft-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
