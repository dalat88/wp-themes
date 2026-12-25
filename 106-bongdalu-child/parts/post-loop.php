<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdl-holder bdl-gridbox">
    <div class="bdl-newsline">
        <?php echo bdl_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="bdl-module bdl-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="bdl-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdl-pagelist')); ?>
        <?php else : ?>
            <section class="bdl-section"><?php echo bdl_empty('Chưa có bài viết phù hợp.'); ?><div class="bdl-section-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdl_intro($args['intro']); ?>
    </div>
    <aside class="bdl-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
