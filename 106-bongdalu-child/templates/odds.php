<?php
defined('ABSPATH') || exit;
$ctx = bdl_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdl-shellbox bdl-layout">
    <div class="bdl-channel">
        <?php echo bdl_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdl_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdl_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdl_odds_card($date); ?>
        <?php echo bdl_intro('odds'); ?>
    </div>
    <aside class="bdl-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
