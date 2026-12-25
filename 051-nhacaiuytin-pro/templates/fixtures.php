<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = NCP_DAY_WINDOWS[$view];
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ncp_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ncp_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ncp_day_card($view, $date); ?>
        <?php echo ncp_intro($view); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
