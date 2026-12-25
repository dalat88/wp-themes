<?php
defined('ABSPATH') || exit;
$ctx = bzvo_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZVO_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzvo-envelope bzvo-lattice">
    <div class="bzvo-roll">
        <?php echo bzvo_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzvo_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzvo_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzvo_day_card($view, $date); ?>
        <?php echo bzvo_intro($view); ?>
    </div>
    <aside class="bzvo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
