<?php
defined('ABSPATH') || exit;
$ctx = gomx_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOMX_DAY_WINDOWS[$view];
get_header();
?>
<div class="gomx-casing gomx-gridbox">
    <div class="gomx-flow">
        <?php echo gomx_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gomx_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gomx_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gomx_day_card($view, $date); ?>
        <?php echo gomx_intro($view); ?>
    </div>
    <aside class="gomx-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
