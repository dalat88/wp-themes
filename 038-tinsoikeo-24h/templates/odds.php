<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TSH_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tsh_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tsh_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tsh_odds_card($date); ?>
        <?php echo tsh_intro('odds'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
