<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TYL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tyl-holder tyl-layout">
    <div class="tyl-listfeed">
        <?php echo tyl_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tyl_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tyl_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tyl_odds_card($date); ?>
        <?php echo tyl_intro('odds'); ?>
    </div>
    <aside class="tyl-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
