<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="skvd-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'skvd-pagerow')); ?>
        <?php else : ?>
            <section class="skvd-section"><?php echo skvd_empty('Chưa có bài viết phù hợp.'); ?><div class="skvd-section-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : skvd_intro($args['intro']); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
