<?php
defined('ABSPATH') || exit;
$ctx = bznh_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZNH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bznh-casing bznh-gridbox">
    <div class="bznh-channel">
        <?php echo bznh_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bznh_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bznh_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bznh_odds_card($date); ?>
        <?php echo bznh_intro('odds'); ?>
    </div>
    <aside class="bznh-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
