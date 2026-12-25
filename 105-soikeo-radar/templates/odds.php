<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKRA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skra_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skra_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skra_odds_card($date); ?>
        <?php echo skra_intro('odds'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
