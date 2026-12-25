<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(KQB_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], kqb_seo_text('inplay', 'short')); ?>
        <section class="kqb-shelf" data-inplay="0"><?php echo kqb_mk_inplay_html(); ?></section>
        <p class="kqb-figures-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo kqb_intro('inplay'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
