<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKVD_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skvd_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skvd_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skvd_odds_card($date); ?>
        <?php echo skvd_intro('odds'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
