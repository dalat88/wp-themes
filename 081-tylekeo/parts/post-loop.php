<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tlk-container tlk-mesh">
    <div class="tlk-newsline">
        <?php echo tlk_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="tlk-module tlk-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="tlk-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'tlk-pagebar')); ?>
        <?php else : ?>
            <section class="tlk-module"><?php echo tlk_empty('Chưa có bài viết phù hợp.'); ?><div class="tlk-module-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : tlk_intro($args['intro']); ?>
    </div>
    <aside class="tlk-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
