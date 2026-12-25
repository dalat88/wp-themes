<?php
defined('ABSPATH') || exit;
$ctx = bzar_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZAR_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzar-envelope bzar-mesh">
    <div class="bzar-flow">
        <?php echo bzar_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzar_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzar_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzar_day_card($view, $date); ?>
        <?php echo bzar_intro($view); ?>
    </div>
    <aside class="bzar-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
