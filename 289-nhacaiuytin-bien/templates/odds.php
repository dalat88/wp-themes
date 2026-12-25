<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTBI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utbi_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utbi_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utbi_odds_card($date); ?>
        <?php echo utbi_intro('odds'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
