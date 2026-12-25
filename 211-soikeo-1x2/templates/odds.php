<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKMW_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skmw_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skmw_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skmw_odds_card($date); ?>
        <?php echo skmw_intro('odds'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
