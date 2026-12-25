<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzde-envelope bzde-lattice">
    <div class="bzde-listfeed">
        <?php echo bzde_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="bzde-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'bzde-pagelist')); ?>
        <?php else : ?>
            <section class="bzde-compartment"><?php echo bzde_empty('Chưa có bài viết phù hợp.'); ?><div class="bzde-compartment-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : bzde_intro($args['intro']); ?>
    </div>
    <aside class="bzde-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
