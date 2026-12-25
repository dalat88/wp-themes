<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOM_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gom-outer gom-matrix">
    <div class="gom-listfeed">
        <?php echo gom_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gom_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gom_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gom_odds_card($date); ?>
        <?php echo gom_intro('odds'); ?>
    </div>
    <aside class="gom-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
