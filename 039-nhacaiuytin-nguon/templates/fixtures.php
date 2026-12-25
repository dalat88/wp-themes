<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTNG_DAY_WINDOWS[$view];
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utng_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utng_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utng_day_card($view, $date); ?>
        <?php echo utng_intro($view); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
