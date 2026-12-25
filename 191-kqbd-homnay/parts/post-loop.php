<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="kzhn-items">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kzhn-pagerow')); ?>
        <?php else : ?>
            <section class="kzhn-bay"><?php echo kzhn_empty('Chưa có bài viết phù hợp.'); ?><div class="kzhn-bay-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kzhn_intro($args['intro']); ?>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
