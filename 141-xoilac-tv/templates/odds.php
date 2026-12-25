<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
$date = $ctx['date'];
[$from, $to, $default] = XLT_DAY_WINDOWS['odds'];
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], xlt_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo xlt_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo xlt_odds_card($date); ?>
        <?php echo xlt_intro('odds'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
