<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDP_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdp_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdp_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdp_odds_card($date); ?>
        <?php echo bdp_intro('odds'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
