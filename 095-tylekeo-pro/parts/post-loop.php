<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tlp-casing tlp-matrix">
    <div class="tlp-listfeed">
        <?php echo tlp_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="tlp-module tlp-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="tlp-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'tlp-pagelist')); ?>
        <?php else : ?>
            <section class="tlp-block"><?php echo tlp_empty('Chưa có bài viết phù hợp.'); ?><div class="tlp-block-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : tlp_intro($args['intro']); ?>
    </div>
    <aside class="tlp-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
