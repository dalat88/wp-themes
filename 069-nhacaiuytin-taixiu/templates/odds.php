<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTOU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utou_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utou_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utou_odds_card($date); ?>
        <?php echo utou_intro('odds'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
