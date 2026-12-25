<?php
defined('ABSPATH') || exit;
$ctx = gml_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GML_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gml-container gml-matrix">
    <div class="gml-listfeed">
        <?php echo gml_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gml_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gml_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gml_odds_card($date); ?>
        <?php echo gml_intro('odds'); ?>
    </div>
    <aside class="gml-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
