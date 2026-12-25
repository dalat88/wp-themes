<?php
defined('ABSPATH') || exit;
$ctx = bdtv_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDTV_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdtv-container bdtv-mesh">
    <div class="bdtv-listfeed">
        <?php echo bdtv_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdtv_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdtv_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdtv_odds_card($date); ?>
        <?php echo bdtv_intro('odds'); ?>
    </div>
    <aside class="bdtv-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
