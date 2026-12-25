<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php echo goxs_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="goxs-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'goxs-leaves')); ?>
        <?php else : ?>
            <section class="goxs-slab"><?php echo goxs_empty('Chưa có bài viết phù hợp.'); ?><div class="goxs-slab-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : goxs_intro($args['intro']); ?>
    </div>
    <aside class="goxs-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
