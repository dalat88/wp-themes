<?php
defined('ABSPATH') || exit;
$ctx = bdli_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDLI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdli-shellbox bdli-gridbox">
    <div class="bdli-flow">
        <?php echo bdli_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdli_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdli_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdli_odds_card($date); ?>
        <?php echo bdli_intro('odds'); ?>
    </div>
    <aside class="bdli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
