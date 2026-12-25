<?php
defined('ABSPATH') || exit;
$ctx = knlv_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNLV_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knlv-container knlv-gridbox">
    <div class="knlv-flow">
        <?php echo knlv_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knlv_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knlv-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knlv-so-up">▲ tăng</span><span class="knlv-so-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knlv_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knlv_odds_card($date); ?>
        <?php echo knlv_notice(); echo knlv_intro('odds'); ?>
    </div>
    <aside class="knlv-vertical">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
