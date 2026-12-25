<?php
defined('ABSPATH') || exit;
$ctx = gosc_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOSC_DAY_WINDOWS[$view];
get_header();
?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php echo gosc_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gosc_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gosc_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gosc_day_card($view, $date); ?>
        <?php echo gosc_intro($view); ?>
    </div>
    <aside class="gosc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
