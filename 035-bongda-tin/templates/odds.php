<?php
defined('ABSPATH') || exit;
$ctx = bdtn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDTN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdtn-casing bdtn-gridbox">
    <div class="bdtn-channel">
        <?php echo bdtn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdtn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdtn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdtn_odds_card($date); ?>
        <?php echo bdtn_intro('odds'); ?>
    </div>
    <aside class="bdtn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
