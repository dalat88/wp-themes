<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKKQ_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skkq_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skkq_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skkq_odds_card($date); ?>
        <?php echo skkq_intro('odds'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
