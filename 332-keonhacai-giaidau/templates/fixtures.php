<?php
defined('ABSPATH') || exit;
$ctx = kngd_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNGD_DAY_WINDOWS[$view];
get_header();
?>
<div class="kngd-outer kngd-gridbox">
    <div class="kngd-listfeed">
        <?php echo kngd_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kngd_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kngd_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kngd_day_card($view, $date); ?>
        <?php echo kngd_intro($view); ?>
    </div>
    <aside class="kngd-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
