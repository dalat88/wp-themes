<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], knl_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo knl_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo knl_odds_card($date); ?>
        <?php echo knl_intro('odds'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
