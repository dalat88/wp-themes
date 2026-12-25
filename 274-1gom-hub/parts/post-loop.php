<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gohu-casing gohu-matrix">
    <div class="gohu-newsline">
        <?php echo gohu_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="gohu-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'gohu-leaves')); ?>
        <?php else : ?>
            <section class="gohu-unit"><?php echo gohu_empty('Chưa có bài viết phù hợp.'); ?><div class="gohu-unit-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : gohu_intro($args['intro']); ?>
    </div>
    <aside class="gohu-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
