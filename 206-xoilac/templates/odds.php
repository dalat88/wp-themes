<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
$date = $ctx['date'];
[$from, $to, $default] = XLC_DAY_WINDOWS['odds'];
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], xlc_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo xlc_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo xlc_odds_card($date); ?>
        <?php echo xlc_intro('odds'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
