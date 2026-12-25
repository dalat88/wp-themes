<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TNU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tnu_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tnu_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tnu_odds_card($date); ?>
        <?php echo tnu_intro('odds'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
