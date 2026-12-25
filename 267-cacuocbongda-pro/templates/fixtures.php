<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = CCP_DAY_WINDOWS[$view];
get_header();
?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ccp_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ccp_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ccp_day_card($view, $date); ?>
        <?php echo ccp_intro($view); ?>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
