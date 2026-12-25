<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNK_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knk_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo knk_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knk_odds_card($date); ?>
        <?php echo knk_intro('odds'); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
