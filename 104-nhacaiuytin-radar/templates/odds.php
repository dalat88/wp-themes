<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTRA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utra_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utra_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utra_odds_card($date); ?>
        <?php echo utra_intro('odds'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
