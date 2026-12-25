<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdkq-envelope bdkq-mesh">
    <div class="bdkq-roll">
        <?php echo bdkq_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="bdkq-section bdkq-writing"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="bdkq-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bdkq-pager')); ?>
        <?php else : ?>
            <section class="bdkq-section"><?php echo bdkq_empty('Chưa có bài viết phù hợp.'); ?><div class="bdkq-section-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bdkq_intro($args['intro']); ?>
    </div>
    <aside class="bdkq-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
