<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKTS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skts_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skts_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skts_odds_card($date); ?>
        <?php echo skts_intro('odds'); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
