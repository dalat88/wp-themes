<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NCP_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ncp_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ncp_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ncp_odds_card($date); ?>
        <?php echo ncp_intro('odds'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
