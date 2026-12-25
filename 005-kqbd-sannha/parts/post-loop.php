<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzcn-envelope kzcn-mesh">
    <div class="kzcn-listfeed">
        <?php echo kzcn_page_top(array(array($args['title'])), $args['title'], $args['lead'] ?? ''); ?>
        <?php if (have_posts()) : ?>
            <div class="kzcn-writeups">
                <?php while (have_posts()) {
                    the_post();
                    get_template_part('parts/post-card');
                } ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→', 'class' => 'kzcn-pager')); ?>
        <?php else : ?>
            <section class="kzcn-compartment"><?php echo kzcn_empty('Chưa có bài viết phù hợp.'); ?><div class="kzcn-compartment-inner"><?php get_search_form(); ?></div></section>
        <?php endif; ?>
        <?php echo empty($args['intro']) ? '' : kzcn_intro($args['intro']); ?>
    </div>
    <aside class="kzcn-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
