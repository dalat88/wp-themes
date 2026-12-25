<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="md-outer md-layout">
    <div class="md-flow">
        <?php echo md_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="md-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'md-pagerow')); ?>
        <?php else : ?>
            <section class="md-slab"><?php echo md_empty('Chưa có bài viết phù hợp.'); ?><div class="md-slab-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : md_intro($args['intro']); ?>
    </div>
    <aside class="md-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
