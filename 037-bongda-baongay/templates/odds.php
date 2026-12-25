<?php
defined('ABSPATH') || exit;
$ctx = bzba_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZBA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzba_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzba_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzba_odds_card($date); ?>
        <?php echo bzba_intro('odds'); ?>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
