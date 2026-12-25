<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKGD_DAY_WINDOWS[$view];
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skgd_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skgd_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skgd_day_card($view, $date); ?>
        <?php echo skgd_intro($view); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
