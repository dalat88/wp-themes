<?php
defined('ABSPATH') || exit;
$ctx = kzcn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZCN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzcn-envelope kzcn-mesh">
    <div class="kzcn-listfeed">
        <?php echo kzcn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzcn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzcn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzcn_odds_card($date); ?>
        <?php echo kzcn_intro('odds'); ?>
    </div>
    <aside class="kzcn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
