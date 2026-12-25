<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php echo goli_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="goli-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'goli-pagebar')); ?>
        <?php else : ?>
            <section class="goli-block"><?php echo goli_empty('Chưa có bài viết phù hợp.'); ?><div class="goli-block-content"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : goli_intro($args['intro']); ?>
    </div>
    <aside class="goli-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
