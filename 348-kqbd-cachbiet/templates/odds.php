<?php
defined('ABSPATH') || exit;
$ctx = kzca_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZCA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzca-outer kzca-lattice">
    <div class="kzca-channel">
        <?php echo kzca_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzca_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzca_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzca_odds_card($date); ?>
        <?php echo kzca_intro('odds'); ?>
    </div>
    <aside class="kzca-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
