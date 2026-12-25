<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTMW_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utmw_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utmw_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utmw_odds_card($date); ?>
        <?php echo utmw_intro('odds'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
