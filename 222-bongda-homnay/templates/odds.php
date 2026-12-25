<?php
defined('ABSPATH') || exit;
$ctx = bdhn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDHN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdhn-shellbox bdhn-matrix">
    <div class="bdhn-newsline">
        <?php echo bdhn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdhn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdhn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdhn_odds_card($date); ?>
        <?php echo bdhn_intro('odds'); ?>
    </div>
    <aside class="bdhn-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
