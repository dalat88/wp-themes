<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKLV_DAY_WINDOWS[$view];
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], sklv_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo sklv_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo sklv_day_card($view, $date); ?>
        <?php echo sklv_intro($view); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
