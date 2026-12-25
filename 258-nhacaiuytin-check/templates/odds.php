<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NCC_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ncc-holder ncc-matrix">
    <div class="ncc-roll">
        <?php echo ncc_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ncc_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ncc_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ncc_odds_card($date); ?>
        <?php echo ncc_intro('odds'); ?>
    </div>
    <aside class="ncc-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
