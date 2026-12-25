<?php
defined('ABSPATH') || exit;
$ctx = lde_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = LDE_DAY_WINDOWS[$view];
get_header();
?>
<div class="lde-casing lde-lattice">
    <div class="lde-flow">
        <?php echo lde_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], lde_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo lde_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo lde_day_card($view, $date); ?>
        <?php echo lde_intro($view); ?>
    </div>
    <aside class="lde-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
