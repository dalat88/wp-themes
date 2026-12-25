<?php
defined('ABSPATH') || exit;
$ctx = kf_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KF_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php echo kf_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kf_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kf_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kf_odds_card($date); ?>
        <?php echo kf_intro('odds'); ?>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
