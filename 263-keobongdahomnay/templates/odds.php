<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KBH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kbh_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kbh_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kbh_odds_card($date); ?>
        <?php echo kbh_intro('odds'); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
