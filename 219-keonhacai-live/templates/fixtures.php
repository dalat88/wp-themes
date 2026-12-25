<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNL_DAY_WINDOWS[$view];
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knl_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knl_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knl_day_card($view, $date); ?>
        <?php echo knl_intro($view); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
