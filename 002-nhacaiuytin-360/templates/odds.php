<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
$date = $ctx['date'];
[$from, $to, $default] = UTTS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], utts_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo utts_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo utts_odds_card($date); ?>
        <?php echo utts_intro('odds'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
