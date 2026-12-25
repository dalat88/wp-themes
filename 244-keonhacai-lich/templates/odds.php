<?php
defined('ABSPATH') || exit;
$ctx = knli_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNLI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knli-container knli-gridbox">
    <div class="knli-flow">
        <?php echo knli_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knli_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knli-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knli-be-up">▲ tăng</span><span class="knli-be-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knli_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knli_odds_card($date); ?>
        <?php echo knli_intro('odds'); echo knli_notice(); ?>
    </div>
    <aside class="knli-pillar">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
