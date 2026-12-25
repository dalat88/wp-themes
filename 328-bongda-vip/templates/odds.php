<?php
defined('ABSPATH') || exit;
$ctx = bzvi_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZVI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzvi_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzvi_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzvi_odds_card($date); ?>
        <?php echo bzvi_intro('odds'); ?>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
