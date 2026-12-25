<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzqg-casing bzqg-lattice">
    <div class="bzqg-listfeed">
        <?php echo bzqg_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="bzqg-articles">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bzqg-pagerow')); ?>
        <?php else : ?>
            <section class="bzqg-section"><?php echo bzqg_empty('Chưa có bài viết phù hợp.'); ?><div class="bzqg-section-bulk"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bzqg_intro($args['intro']); ?>
    </div>
    <aside class="bzqg-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
