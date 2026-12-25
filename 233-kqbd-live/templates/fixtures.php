<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KQL_DAY_WINDOWS[$view];
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kql_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kql_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kql_day_card($view, $date); ?>
        <?php echo kql_intro($view); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
