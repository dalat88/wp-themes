<?php
defined('ABSPATH') || exit;
$ctx = gotv_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOTV_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gotv-container gotv-mosaic">
    <div class="gotv-listfeed">
        <?php echo gotv_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gotv_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gotv_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gotv_odds_card($date); ?>
        <?php echo gotv_intro('odds'); ?>
    </div>
    <aside class="gotv-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
