<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NWG_DAY_WINDOWS['odds'];
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], nwg_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo nwg_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo nwg_odds_card($date); ?>
        <?php echo nwg_intro('odds'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
