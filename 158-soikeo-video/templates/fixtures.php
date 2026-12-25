<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKVD_DAY_WINDOWS[$view];
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skvd_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skvd_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skvd_day_card($view, $date); ?>
        <?php echo skvd_intro($view); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
