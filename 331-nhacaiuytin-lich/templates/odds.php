<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTLI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utli_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utli_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utli_odds_card($date); ?>
        <?php echo utli_intro('odds'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
