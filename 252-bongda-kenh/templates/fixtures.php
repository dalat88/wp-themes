<?php
defined('ABSPATH') || exit;
$ctx = bzke_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZKE_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzke-container bzke-lattice">
    <div class="bzke-channel">
        <?php echo bzke_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzke_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzke_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzke_day_card($view, $date); ?>
        <?php echo bzke_intro($view); ?>
    </div>
    <aside class="bzke-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
