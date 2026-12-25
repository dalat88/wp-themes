<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNP_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knp_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo knp_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knp_odds_card($date); ?>
        <?php echo knp_intro('odds'); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
