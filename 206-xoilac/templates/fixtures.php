<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = XLC_DAY_WINDOWS[$view];
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], xlc_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo xlc_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo xlc_day_card($view, $date); ?>
        <?php echo xlc_intro($view); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
