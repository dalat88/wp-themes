<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
$date = $ctx['date'];
[$from, $to, $default] = CCB_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ccb_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ccb_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ccb_odds_card($date); ?>
        <?php echo ccb_intro('odds'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
