<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTNG_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utng_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utng_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utng_odds_card($date); ?>
        <?php echo utng_intro('odds'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
