<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNM_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knm_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo knm_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knm_odds_card($date); ?>
        <?php echo knm_intro('odds'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
