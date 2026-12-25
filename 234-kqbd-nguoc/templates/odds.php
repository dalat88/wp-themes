<?php
defined('ABSPATH') || exit;
$ctx = kzng_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZNG_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzng-casing kzng-mesh">
    <div class="kzng-roll">
        <?php echo kzng_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzng_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzng_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzng_odds_card($date); ?>
        <?php echo kzng_intro('odds'); ?>
    </div>
    <aside class="kzng-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
