<?php
defined('ABSPATH') || exit;
$ctx = gomx_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOMX_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gomx-casing gomx-gridbox">
    <div class="gomx-flow">
        <?php echo gomx_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gomx_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gomx_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gomx_odds_card($date); ?>
        <?php echo gomx_intro('odds'); ?>
    </div>
    <aside class="gomx-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
