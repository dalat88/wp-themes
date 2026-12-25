<?php
defined('ABSPATH') || exit;
$ctx = bzcl_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZCL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzcl-casing bzcl-gridbox">
    <div class="bzcl-flow">
        <?php echo bzcl_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzcl_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzcl_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzcl_odds_card($date); ?>
        <?php echo bzcl_intro('odds'); ?>
    </div>
    <aside class="bzcl-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
