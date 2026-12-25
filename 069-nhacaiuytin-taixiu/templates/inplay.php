<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array(UTOU_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], utou_seo_text('inplay', 'short')); ?>
        <section class="utou-module" data-inplay="0"><?php echo utou_mk_inplay_html(); ?></section>
        <p class="utou-trading-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo utou_intro('inplay'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
