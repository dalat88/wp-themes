<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKRA_DAY_WINDOWS[$view];
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skra_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skra_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skra_day_card($view, $date); ?>
        <?php echo skra_intro($view); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
