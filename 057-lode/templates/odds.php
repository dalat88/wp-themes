<?php
defined('ABSPATH') || exit;
$ctx = lde_ctx();
$date = $ctx['date'];
[$from, $to, $default] = LDE_DAY_WINDOWS['odds'];
get_header();
?>
<div class="lde-casing lde-lattice">
    <div class="lde-flow">
        <?php echo lde_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], lde_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo lde_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo lde_odds_card($date); ?>
        <?php echo lde_intro('odds'); ?>
    </div>
    <aside class="lde-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
