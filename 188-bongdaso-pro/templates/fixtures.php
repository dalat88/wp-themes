<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDP_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdp_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdp_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdp_day_card($view, $date); ?>
        <?php echo bdp_intro($view); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
