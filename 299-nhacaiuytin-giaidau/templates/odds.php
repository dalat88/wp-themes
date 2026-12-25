<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTGD_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utgd_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utgd_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utgd_odds_card($date); ?>
        <?php echo utgd_intro('odds'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
