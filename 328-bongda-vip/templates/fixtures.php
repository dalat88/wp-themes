<?php
defined('ABSPATH') || exit;
$ctx = bzvi_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZVI_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzvi_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzvi_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzvi_day_card($view, $date); ?>
        <?php echo bzvi_intro($view); ?>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
