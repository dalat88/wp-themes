<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKDC_DAY_WINDOWS[$view];
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skdc_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skdc_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skdc_day_card($view, $date); ?>
        <?php echo skdc_intro($view); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
