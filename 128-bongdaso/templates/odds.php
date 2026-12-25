<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bds_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bds_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bds_odds_card($date); ?>
        <?php echo bds_intro('odds'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
