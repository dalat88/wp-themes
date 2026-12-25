<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzng-casing kzng-mesh">
    <div class="kzng-roll">
        <?php echo kzng_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="kzng-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kzng-paging')); ?>
        <?php else : ?>
            <section class="kzng-sheet"><?php echo kzng_empty('Chưa có bài viết phù hợp.'); ?><div class="kzng-sheet-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kzng_intro($args['intro']); ?>
    </div>
    <aside class="kzng-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
