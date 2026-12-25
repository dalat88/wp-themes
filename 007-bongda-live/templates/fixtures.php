<?php
defined('ABSPATH') || exit;
$ctx = bdlv_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDLV_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdlv-holder bdlv-matrix">
    <div class="bdlv-flow">
        <?php echo bdlv_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdlv_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdlv_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdlv_day_card($view, $date); ?>
        <?php echo bdlv_intro($view); ?>
    </div>
    <aside class="bdlv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
