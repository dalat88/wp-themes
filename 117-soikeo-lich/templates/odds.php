<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKLI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skli_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skli_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skli_odds_card($date); ?>
        <?php echo skli_intro('odds'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
