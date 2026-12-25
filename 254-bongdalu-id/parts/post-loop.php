<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="blu-outer blu-lattice">
    <div class="blu-flow">
        <?php echo blu_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="blu-unit blu-writing"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="blu-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'blu-leaves')); ?>
        <?php else : ?>
            <section class="blu-unit"><?php echo blu_empty('Chưa có bài viết phù hợp.'); ?><div class="blu-unit-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : blu_intro($args['intro']); ?>
    </div>
    <aside class="blu-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
