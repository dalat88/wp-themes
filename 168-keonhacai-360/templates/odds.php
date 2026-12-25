<?php
defined('ABSPATH') || exit;
$ctx = knts_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNTS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knts-outer knts-mesh">
    <div class="knts-flow">
        <?php echo knts_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knts_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knts-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knts-at-up">▲ tăng</span><span class="knts-at-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knts_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knts_odds_card($date); ?>
        <?php echo knts_notice(); ?>
        <?php echo knts_intro('odds'); ?>
    </div>
    <aside class="knts-lane">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
