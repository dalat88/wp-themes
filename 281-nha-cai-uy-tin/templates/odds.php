<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NCT_DAY_WINDOWS['odds'];
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], nct_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo nct_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo nct_odds_card($date); ?>
        <?php echo nct_intro('odds'); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
