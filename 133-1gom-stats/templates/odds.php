<?php
defined('ABSPATH') || exit;
$ctx = gost_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOST_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gost-outer gost-matrix">
    <div class="gost-listfeed">
        <?php echo gost_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gost_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gost_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gost_odds_card($date); ?>
        <?php echo gost_intro('odds'); ?>
    </div>
    <aside class="gost-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
