<?php
defined('ABSPATH') || exit;
$ctx = kztg_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZTG_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kztg-shellbox kztg-mesh">
    <div class="kztg-flow">
        <?php echo kztg_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kztg_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kztg_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kztg_odds_card($date); ?>
        <?php echo kztg_intro('odds'); ?>
    </div>
    <aside class="kztg-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
