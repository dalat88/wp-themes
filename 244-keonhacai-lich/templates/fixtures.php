<?php
defined('ABSPATH') || exit;
$ctx = knli_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNLI_DAY_WINDOWS[$view];
get_header();
?>
<div class="knli-container knli-gridbox">
    <div class="knli-flow">
        <?php echo knli_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knli_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knli_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knli_day_card($view, $date); ?>
        <?php echo knli_intro($view); ?>
    </div>
    <aside class="knli-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
