<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
$date = $ctx['date'];
[$from, $to, $default] = NCU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ncu_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ncu_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ncu_odds_card($date); ?>
        <?php echo ncu_intro('odds'); ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
