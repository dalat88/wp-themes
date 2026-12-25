<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOM_DAY_WINDOWS[$view];
get_header();
?>
<div class="gom-outer gom-matrix">
    <div class="gom-listfeed">
        <?php echo gom_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gom_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gom_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gom_day_card($view, $date); ?>
        <?php echo gom_intro($view); ?>
    </div>
    <aside class="gom-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
