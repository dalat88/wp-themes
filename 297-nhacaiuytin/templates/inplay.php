<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(array(array(NCU_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], ncu_seo_text('inplay', 'short')); ?>
        <section class="ncu-block" data-inplay="0"><?php echo ncu_mk_inplay_html(); ?></section>
        <p class="ncu-pricelist-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo ncu_intro('inplay'); ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
