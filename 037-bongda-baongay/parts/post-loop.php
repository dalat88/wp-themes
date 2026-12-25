<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="bzba-pieces">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bzba-pagerow')); ?>
        <?php else : ?>
            <section class="bzba-module"><?php echo bzba_empty('Chưa có bài viết phù hợp.'); ?><div class="bzba-module-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bzba_intro($args['intro']); ?>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
