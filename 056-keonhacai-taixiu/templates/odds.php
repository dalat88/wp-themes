<?php
defined('ABSPATH') || exit;
$ctx = knou_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNOU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knou-container knou-mesh">
    <div class="knou-roll">
        <?php echo knou_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knou_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knou-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knou-at-up">▲ tăng</span><span class="knou-at-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knou_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knou_odds_card($date); ?>
        <?php echo knou_intro('odds'); echo knou_notice(); ?>
    </div>
    <aside class="knou-vertical">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
