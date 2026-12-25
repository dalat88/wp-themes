<?php
defined('ABSPATH') || exit;
$ctx = knlv_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNLV_DAY_WINDOWS[$view];
get_header();
?>
<div class="knlv-container knlv-gridbox">
    <div class="knlv-flow">
        <?php echo knlv_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knlv_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knlv_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knlv_day_card($view, $date); ?>
        <?php echo knlv_intro($view); ?>
    </div>
    <aside class="knlv-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
