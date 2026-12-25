<?php
defined('ABSPATH') || exit;
$ctx = kzsa_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZSA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzsa-envelope kzsa-lattice">
    <div class="kzsa-listfeed">
        <?php echo kzsa_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzsa_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzsa_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzsa_odds_card($date); ?>
        <?php echo kzsa_intro('odds'); ?>
    </div>
    <aside class="kzsa-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
