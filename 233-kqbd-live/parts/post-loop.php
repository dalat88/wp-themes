<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kql-outer kql-matrix">
    <div class="kql-newsline">
        <?php echo kql_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="kql-sheet kql-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="kql-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kql-pagelist')); ?>
        <?php else : ?>
            <section class="kql-sheet"><?php echo kql_empty('Chưa có bài viết phù hợp.'); ?><div class="kql-sheet-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kql_intro($args['intro']); ?>
    </div>
    <aside class="kql-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
