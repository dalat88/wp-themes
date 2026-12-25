<?php
defined('ABSPATH') || exit;
$ctx = knbd_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNBD_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knbd-envelope knbd-mesh">
    <div class="knbd-roll">
        <?php echo knbd_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knbd_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knbd-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knbd-has-up">▲ tăng</span><span class="knbd-has-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knbd_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knbd_odds_card($date); ?>
        <?php echo knbd_notice(); ?>
        <?php echo knbd_intro('odds'); ?>
    </div>
    <aside class="knbd-lane">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
