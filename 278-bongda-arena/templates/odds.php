<?php
defined('ABSPATH') || exit;
$ctx = bzar_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZAR_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzar-envelope bzar-mesh">
    <div class="bzar-flow">
        <?php echo bzar_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzar_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzar_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzar_odds_card($date); ?>
        <?php echo bzar_intro('odds'); ?>
    </div>
    <aside class="bzar-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
