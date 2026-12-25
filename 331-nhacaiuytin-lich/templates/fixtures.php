<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTLI_DAY_WINDOWS[$view];
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utli_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utli_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utli_day_card($view, $date); ?>
        <?php echo utli_intro($view); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
