<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skn_odds_card($date); ?>
        <?php echo skn_intro('odds'); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
