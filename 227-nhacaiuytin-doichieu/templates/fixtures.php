<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTDC_DAY_WINDOWS[$view];
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utdc_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utdc_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utdc_day_card($view, $date); ?>
        <?php echo utdc_intro($view); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
