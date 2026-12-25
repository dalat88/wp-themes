<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tll-container tll-mosaic">
    <div class="tll-flow">
        <?php echo tll_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?><section class="tll-sheet tll-prose"><p><?php echo esc_html(trim($args['lead'])); ?></p></section><?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="tll-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'tll-leaves')); ?>
        <?php else : ?>
            <section class="tll-sheet"><?php echo tll_empty('Chưa có bài viết phù hợp.'); ?><div class="tll-sheet-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : tll_intro($args['intro']); ?>
    </div>
    <aside class="tll-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
