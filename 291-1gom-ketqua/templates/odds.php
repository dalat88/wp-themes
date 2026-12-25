<?php
defined('ABSPATH') || exit;
$ctx = gokq_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOKQ_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gokq-casing gokq-layout">
    <div class="gokq-flow">
        <?php echo gokq_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gokq_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gokq_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gokq_odds_card($date); ?>
        <?php echo gokq_intro('odds'); ?>
    </div>
    <aside class="gokq-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
