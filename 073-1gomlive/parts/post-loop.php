<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gml-casing gml-mesh">
    <div class="gml-flow">
        <?php echo gml_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="gml-sheet gml-content"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="gml-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gml-pagelist')); ?>
        <?php else : ?>
            <section class="gml-block"><?php echo gml_empty('Chưa có bài viết phù hợp.'); ?><div class="gml-block-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gml_intro($args['intro']); ?>
    </div>
    <aside class="gml-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
