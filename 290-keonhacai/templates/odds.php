<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNC_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knc_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knc-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knc-may-up">▲ tăng</span><span class="knc-may-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knc_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knc_odds_card($date); ?>
        <?php echo knc_notice(); ?>
        <?php echo knc_keo_hub('Đọc kèo đúng cách'); ?>
        <?php echo knc_intro_faq('odds'); ?>
    </div>
    <aside class="knc-stackcol">
        <?php echo knc_bookmaker_card(); ?>
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
