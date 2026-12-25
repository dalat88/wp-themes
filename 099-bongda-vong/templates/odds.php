<?php
defined('ABSPATH') || exit;
$ctx = bzvo_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BZVO_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bzvo-envelope bzvo-lattice">
    <div class="bzvo-roll">
        <?php echo bzvo_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bzvo_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bzvo_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bzvo_odds_card($date); ?>
        <?php echo bzvo_intro('odds'); ?>
    </div>
    <aside class="bzvo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
