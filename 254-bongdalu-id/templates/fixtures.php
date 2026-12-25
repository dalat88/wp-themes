<?php
defined('ABSPATH') || exit;
$ctx = blu_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BLU_DAY_WINDOWS[$view];
get_header();
?>
<div class="blu-outer blu-lattice">
    <div class="blu-flow">
        <?php echo blu_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], blu_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo blu_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo blu_day_card($view, $date); ?>
        <?php echo blu_intro($view); ?>
    </div>
    <aside class="blu-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
