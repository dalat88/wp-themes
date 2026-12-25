<?php
defined('ABSPATH') || exit;
$ctx = knkq_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNKQ_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knkq-envelope knkq-lattice">
    <div class="knkq-flow">
        <?php echo knkq_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knkq_seo_text('odds', 'short'), ' data-day-title'); ?>
        <div class="knkq-legend" aria-label="Cách đọc bảng kèo">
            <span><b>Châu Á</b> kèo · chủ · khách</span>
            <span><b>Tài xỉu</b> kèo · tài · xỉu</span>
            <span><b>1X2</b> chủ · hòa · khách</span>
            <span class="knkq-by-up">▲ tăng</span><span class="knkq-by-down">▼ giảm</span><span>so với giá mở cửa</span>
        </div>
        <?php echo knkq_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knkq_odds_card($date); ?>
        <?php echo knkq_notice(); echo knkq_intro('odds'); ?>
    </div>
    <aside class="knkq-colbox">
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
