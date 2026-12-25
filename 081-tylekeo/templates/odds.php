<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TLK_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tlk_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tlk_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tlk_odds_card($date); ?>
        <?php echo tlk_intro('odds'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
