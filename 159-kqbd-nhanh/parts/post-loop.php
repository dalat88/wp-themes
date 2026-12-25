<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="kzna-records">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kzna-pagelist')); ?>
        <?php else : ?>
            <section class="kzna-shelf"><?php echo kzna_empty('Chưa có bài viết phù hợp.'); ?><div class="kzna-shelf-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kzna_intro($args['intro']); ?>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
