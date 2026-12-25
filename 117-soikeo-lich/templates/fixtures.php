<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKLI_DAY_WINDOWS[$view];
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skli_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skli_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skli_day_card($view, $date); ?>
        <?php echo skli_intro($view); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
