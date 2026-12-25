<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="nwg-holder nwg-gridbox">
    <div class="nwg-flow">
        <?php echo nwg_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !is_paged() && !empty($args['lead'])) : ?>
            <div class="ncb-module ncb-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="nwg-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'nwg-paging')); ?>
        <?php else : ?>
            <section class="nwg-section"><?php echo nwg_empty('Chưa có bài viết phù hợp.'); ?><div class="nwg-section-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : nwg_intro($args['intro']); ?>
    </div>
    <aside class="nwg-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
