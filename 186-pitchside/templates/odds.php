<?php
defined('ABSPATH') || exit;
$ctx = ps_ctx();
$date = $ctx['date'];
[$from, $to, $default] = PS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ps-holder ps-mosaic">
    <div class="ps-channel">
        <?php echo ps_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ps_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ps_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ps_odds_card($date); ?>
        <?php echo ps_intro('odds'); ?>
    </div>
    <aside class="ps-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
