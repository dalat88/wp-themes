<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NCH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], nch_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo nch_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo nch_odds_card($date); ?>
        <?php echo nch_intro('odds'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
