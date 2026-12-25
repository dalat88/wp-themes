<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NCB_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ncb_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ncb_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ncb_odds_card($date); ?>
        <?php echo ncb_intro('odds'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
