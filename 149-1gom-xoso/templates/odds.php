<?php
defined('ABSPATH') || exit;
$ctx = goxs_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOXS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php echo goxs_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], goxs_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo goxs_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo goxs_odds_card($date); ?>
        <?php echo goxs_intro('odds'); ?>
    </div>
    <aside class="goxs-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
