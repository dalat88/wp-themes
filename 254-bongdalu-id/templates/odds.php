<?php
defined('ABSPATH') || exit;
$ctx = blu_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BLU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php echo blu_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], blu_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo blu_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo blu_odds_card($date); ?>
        <?php echo blu_intro('odds'); ?>
    </div>
    <aside class="blu-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
