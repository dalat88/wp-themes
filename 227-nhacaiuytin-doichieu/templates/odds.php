<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTDC_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utdc_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utdc_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utdc_odds_card($date); ?>
        <?php echo utdc_intro('odds'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
