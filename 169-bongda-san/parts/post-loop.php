<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzsa-envelope bzsa-layout">
    <div class="bzsa-flow">
        <?php echo bzsa_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="bzsa-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bzsa-paging')); ?>
        <?php else : ?>
            <section class="bzsa-block"><?php echo bzsa_empty('Chưa có bài viết phù hợp.'); ?><div class="bzsa-block-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bzsa_intro($args['intro']); ?>
    </div>
    <aside class="bzsa-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
