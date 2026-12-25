<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TSK_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tsk_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tsk_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tsk_odds_card($date); ?>
        <?php echo tsk_intro('odds'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
