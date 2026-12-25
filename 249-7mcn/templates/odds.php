<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = MCN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], mcn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo mcn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo mcn_odds_card($date); ?>
        <?php echo mcn_intro('odds'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
