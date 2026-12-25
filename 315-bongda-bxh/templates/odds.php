<?php
defined('ABSPATH') || exit;
$ctx = bdbh_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDBH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdbh-outer bdbh-mosaic">
    <div class="bdbh-listfeed">
        <?php echo bdbh_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdbh_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdbh_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdbh_odds_card($date); ?>
        <?php echo bdbh_intro('odds'); ?>
    </div>
    <aside class="bdbh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
