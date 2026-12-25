<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array(NCC_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], ncc_seo_text('inplay', 'short')); ?>
        <section class="ncc-pane" data-inplay="0"><?php echo ncc_mk_inplay_html(); ?></section>
        <p class="ncc-trading-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo ncc_intro('inplay'); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
