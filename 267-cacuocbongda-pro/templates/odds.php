<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
$date = $ctx['date'];
[$from, $to, $default] = CCP_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ccp_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ccp_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ccp_odds_card($date); ?>
        <?php echo ccp_intro('odds'); ?>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
