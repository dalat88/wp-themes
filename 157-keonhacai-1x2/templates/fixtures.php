<?php
defined('ABSPATH') || exit;
$ctx = knmw_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNMW_DAY_WINDOWS[$view];
get_header();
?>
<div class="knmw-outer knmw-layout">
    <div class="knmw-listfeed">
        <?php echo knmw_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knmw_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knmw_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knmw_day_card($view, $date); ?>
        <?php echo knmw_intro($view); ?>
    </div>
    <aside class="knmw-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
