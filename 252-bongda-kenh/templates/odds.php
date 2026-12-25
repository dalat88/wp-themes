<?php
defined('ABSPATH') || exit;
$ctx = bzke_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZKE_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzke-container bzke-lattice">
    <div class="bzke-channel">
        <?php echo bzke_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzke_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzke_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzke_odds_card($date); ?>
        <?php echo bzke_intro('odds'); ?>
    </div>
    <aside class="bzke-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
