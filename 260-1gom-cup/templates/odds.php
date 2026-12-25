<?php
defined('ABSPATH') || exit;
$ctx = gocu_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOCU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gocu-envelope gocu-lattice">
    <div class="gocu-roll">
        <?php echo gocu_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gocu_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gocu_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gocu_odds_card($date); ?>
        <?php echo gocu_intro('odds'); ?>
    </div>
    <aside class="gocu-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
