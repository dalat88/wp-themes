<?php
defined('ABSPATH') || exit;
$ctx = bzde_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZDE_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzde-envelope bzde-lattice">
    <div class="bzde-listfeed">
        <?php echo bzde_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzde_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzde_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzde_odds_card($date); ?>
        <?php echo bzde_intro('odds'); ?>
    </div>
    <aside class="bzde-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
