<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = XLT_DAY_WINDOWS[$view];
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], xlt_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo xlt_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo xlt_day_card($view, $date); ?>
        <?php echo xlt_intro($view); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
