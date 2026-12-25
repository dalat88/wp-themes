<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TLS_DAY_WINDOWS[$view];
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tls_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tls_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tls_day_card($view, $date); ?>
        <?php echo tls_intro($view); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
