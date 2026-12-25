<?php
defined('ABSPATH') || exit;
$ctx = gocu_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOCU_DAY_WINDOWS[$view];
get_header();
?>
<div class="gocu-envelope gocu-lattice">
    <div class="gocu-roll">
        <?php echo gocu_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gocu_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gocu_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gocu_day_card($view, $date); ?>
        <?php echo gocu_intro($view); ?>
    </div>
    <aside class="gocu-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
