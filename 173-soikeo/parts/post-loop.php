<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skb-envelope skb-lattice">
    <div class="skb-newsline">
        <?php echo skb_page_top(array(array($args['title'])), $args['title'], is_category() ? '' : ($args['lead'] ?? '')); ?>
        <?php if (is_category() && !empty($args['lead'])) : ?>
            <section class="skb-sheet skb-wording"><p><?php echo esc_html(trim($args['lead'])); ?></p></section>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="skb-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'skb-leaves')); ?>
        <?php else : ?>
            <section class="skb-sheet"><?php echo skb_empty('Chưa có bài viết phù hợp.'); ?><div class="skb-sheet-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : skb_intro($args['intro']); ?>
    </div>
    <aside class="skb-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
