<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDHH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdhh_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdhh_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdhh_odds_card($date); ?>
        <?php echo bdhh_intro('odds'); ?>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
