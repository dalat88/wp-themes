<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKPR_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skpr_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skpr_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skpr_odds_card($date); ?>
        <?php echo skpr_intro('odds'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
