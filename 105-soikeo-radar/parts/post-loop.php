<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="skra-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'skra-pagerow')); ?>
        <?php else : ?>
            <section class="skra-tray"><?php echo skra_empty('Chưa có bài viết phù hợp.'); ?><div class="skra-tray-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : skra_intro($args['intro']); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
