<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTGD_DAY_WINDOWS[$view];
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utgd_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utgd_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utgd_day_card($view, $date); ?>
        <?php echo utgd_intro($view); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
