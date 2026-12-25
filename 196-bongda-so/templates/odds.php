<?php
defined('ABSPATH') || exit;
$ctx = bdso_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDSO_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdso-envelope bdso-lattice">
    <div class="bdso-roll">
        <?php echo bdso_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdso_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdso_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdso_odds_card($date); ?>
        <?php echo bdso_intro('odds'); ?>
    </div>
    <aside class="bdso-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
