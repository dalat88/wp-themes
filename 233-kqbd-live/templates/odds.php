<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KQL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kql_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kql_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kql_odds_card($date); ?>
        <?php echo kql_intro('odds'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
