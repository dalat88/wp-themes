<?php
defined('ABSPATH') || exit;
$ctx = knmw_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNMW_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knmw-outer knmw-layout">
    <div class="knmw-listfeed">
        <?php echo knmw_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knmw_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knmw-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knmw-so-up">▲ tăng</span><span class="knmw-so-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knmw_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knmw_odds_card($date); ?>
        <?php echo knmw_notice(); ?>
        <?php echo knmw_intro('odds'); ?>
    </div>
    <aside class="knmw-pillar">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
