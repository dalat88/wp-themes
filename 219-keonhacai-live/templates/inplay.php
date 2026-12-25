<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(KNL_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], knl_seo_text('inplay', 'short')); ?>
        <section class="knl-unit" data-inplay="0"><?php echo knl_mk_inplay_html(); ?></section>
        <p class="knl-tariff-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo knl_intro('inplay'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
