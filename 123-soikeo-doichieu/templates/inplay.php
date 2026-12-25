<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array(SKDC_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], skdc_seo_text('inplay', 'short')); ?>
        <section class="skdc-compartment" data-inplay="0"><?php echo skdc_mk_inplay_html(); ?></section>
        <p class="skdc-trading-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo skdc_intro('inplay'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
