<?php
defined('ABSPATH') || exit;
$ctx = bdlv_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDLV_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdlv-holder bdlv-matrix">
    <div class="bdlv-flow">
        <?php echo bdlv_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdlv_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdlv_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdlv_odds_card($date); ?>
        <?php echo bdlv_intro('odds'); ?>
    </div>
    <aside class="bdlv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
