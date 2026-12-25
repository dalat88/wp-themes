<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (!empty($args['category_copy'])) : ?>
            <div class="kbl-tray kbl-prose"><p><?php echo esc_html($args['category_copy']); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="kbl-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kbl-pagelist')); ?>
        <?php else : ?>
            <section class="kbl-tray"><?php echo kbl_empty('Chưa có bài viết phù hợp.'); ?><div class="kbl-tray-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kbl_intro($args['intro']); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
