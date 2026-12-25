<?php
defined('ABSPATH') || exit;
$ctx = knah_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNAH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knah_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knah-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knah-st-up">▲ tăng</span><span class="knah-st-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knah_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knah_odds_card($date); ?>
        <?php echo knah_notice(); ?>
        <?php echo knah_intro('odds'); ?>
    </div>
    <aside class="knah-pillar">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
