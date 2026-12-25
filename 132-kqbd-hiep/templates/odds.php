<?php
defined('ABSPATH') || exit;
$ctx = kzhi_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZHI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzhi-shellbox kzhi-mosaic">
    <div class="kzhi-channel">
        <?php echo kzhi_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzhi_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzhi_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzhi_odds_card($date); ?>
        <?php echo kzhi_intro('odds'); ?>
    </div>
    <aside class="kzhi-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
