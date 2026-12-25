<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = CCB_DAY_WINDOWS[$view];
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ccb_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ccb_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ccb_day_card($view, $date); ?>
        <?php echo ccb_intro($view); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
