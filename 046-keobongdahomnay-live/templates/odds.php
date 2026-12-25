<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KBL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kbl_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kbl_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kbl_odds_card($date); ?>
        <?php echo kbl_intro('odds'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
