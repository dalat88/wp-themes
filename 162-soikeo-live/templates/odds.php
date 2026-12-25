<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKLV_DAY_WINDOWS['odds'];
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], sklv_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo sklv_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo sklv_odds_card($date); ?>
        <?php echo sklv_intro('odds'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
