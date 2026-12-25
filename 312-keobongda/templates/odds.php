<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KBO_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kbo_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kbo_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kbo_odds_card($date); ?>
        <?php echo kbo_intro('odds'); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
