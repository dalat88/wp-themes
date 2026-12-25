<?php
defined('ABSPATH') || exit;
$ctx = kzhn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZHN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzhn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzhn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzhn_odds_card($date); ?>
        <?php echo kzhn_intro('odds'); ?>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
