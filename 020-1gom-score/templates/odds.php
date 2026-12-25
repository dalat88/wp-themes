<?php
defined('ABSPATH') || exit;
$ctx = gosc_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOSC_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php echo gosc_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gosc_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gosc_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gosc_odds_card($date); ?>
        <?php echo gosc_intro('odds'); ?>
    </div>
    <aside class="gosc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
