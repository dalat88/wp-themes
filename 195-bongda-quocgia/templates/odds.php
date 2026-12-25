<?php
defined('ABSPATH') || exit;
$ctx = bzqg_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZQG_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzqg-casing bzqg-lattice">
    <div class="bzqg-listfeed">
        <?php echo bzqg_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzqg_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzqg_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzqg_odds_card($date); ?>
        <?php echo bzqg_intro('odds'); ?>
    </div>
    <aside class="bzqg-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
