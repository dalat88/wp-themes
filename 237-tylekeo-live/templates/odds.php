<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TLL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tll_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tll_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tll_odds_card($date); ?>
        <?php echo tll_intro('odds'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
