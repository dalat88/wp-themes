<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="utbi-newsitems">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'utbi-pagelist')); ?>
        <?php else : ?>
            <section class="utbi-compartment"><?php echo utbi_empty('Chưa có bài viết phù hợp.'); ?><div class="utbi-compartment-core"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : utbi_intro($args['intro']); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
