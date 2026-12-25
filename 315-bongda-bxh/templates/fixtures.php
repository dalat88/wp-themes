<?php
defined('ABSPATH') || exit;
$ctx = bdbh_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDBH_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdbh-outer bdbh-mosaic">
    <div class="bdbh-listfeed">
        <?php echo bdbh_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdbh_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdbh_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdbh_day_card($view, $date); ?>
        <?php echo bdbh_intro($view); ?>
    </div>
    <aside class="bdbh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
