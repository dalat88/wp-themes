<?php
defined('ABSPATH') || exit;
$ctx = knpr_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNPR_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knpr-shellbox knpr-lattice">
    <div class="knpr-newsline">
        <?php echo knpr_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knpr_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knpr-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knpr-st-up">▲ tăng</span><span class="knpr-st-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knpr_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knpr_odds_card($date); ?>
        <?php echo knpr_notice(); ?>
        <?php echo knpr_intro('odds'); ?>
    </div>
    <aside class="knpr-column">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
