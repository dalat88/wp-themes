<?php
defined('ABSPATH') || exit;
$ctx = md_ctx();
$date = $ctx['date'];
[$from, $to, $default] = MD_DAY_WINDOWS['odds'];
get_header();
?>
<div class="md-envelope md-mosaic">
    <div class="md-listfeed">
        <?php echo md_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], md_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo md_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo md_odds_card($date); ?>
        <?php echo md_intro('odds'); ?>
    </div>
    <aside class="md-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
