<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKGD_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skgd_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skgd_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skgd_odds_card($date); ?>
        <?php echo skgd_intro('odds'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
