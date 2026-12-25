<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKN_DAY_WINDOWS[$view];
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skn_day_card($view, $date); ?>
        <?php echo skn_intro($view); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
