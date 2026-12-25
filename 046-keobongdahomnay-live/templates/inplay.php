<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array(KBL_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], kbl_seo_text('inplay', 'short')); ?>
        <section class="kbl-tray" data-inplay="0"><?php echo kbl_mk_inplay_html(); ?></section>
        <p class="kbl-exchange-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo kbl_intro('inplay'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
