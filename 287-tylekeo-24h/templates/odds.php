<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TLH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tlh_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tlh_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tlh_odds_card($date); ?>
        <?php echo tlh_intro('odds'); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
