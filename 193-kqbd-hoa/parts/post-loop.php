<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzho-container kzho-mosaic">
    <div class="kzho-listfeed">
        <?php echo kzho_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="kzho-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kzho-leaves')); ?>
        <?php else : ?>
            <section class="kzho-pane"><?php echo kzho_empty('Chưa có bài viết phù hợp.'); ?><div class="kzho-pane-middle"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kzho_intro($args['intro']); ?>
    </div>
    <aside class="kzho-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
