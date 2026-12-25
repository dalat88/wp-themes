<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNT_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knt_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo knt_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knt_odds_card($date); ?>
        <?php echo knt_intro('odds'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
