<?php
defined('ABSPATH') || exit;
$ctx = bzcl_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZCL_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzcl-casing bzcl-gridbox">
    <div class="bzcl-flow">
        <?php echo bzcl_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzcl_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzcl_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzcl_day_card($view, $date); ?>
        <?php echo bzcl_intro($view); ?>
    </div>
    <aside class="bzcl-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
