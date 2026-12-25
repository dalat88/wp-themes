<?php
defined('ABSPATH') || exit;
$ctx = goli_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOLI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php echo goli_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], goli_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo goli_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo goli_odds_card($date); ?>
        <?php echo goli_intro('odds'); ?>
    </div>
    <aside class="goli-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
