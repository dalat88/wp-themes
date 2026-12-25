<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TLP_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tlp_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tlp_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tlp_odds_card($date); ?>
        <?php echo tlp_intro('odds'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
