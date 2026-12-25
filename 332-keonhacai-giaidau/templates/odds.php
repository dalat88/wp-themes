<?php
defined('ABSPATH') || exit;
$ctx = kngd_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNGD_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kngd-outer kngd-gridbox">
    <div class="kngd-listfeed">
        <?php echo kngd_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kngd_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="kngd-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="kngd-so-up">▲ tăng</span><span class="kngd-so-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo kngd_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kngd_odds_card($date); ?>
        <?php echo kngd_notice(); echo kngd_intro('odds'); ?>
    </div>
    <aside class="kngd-stackcol">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
