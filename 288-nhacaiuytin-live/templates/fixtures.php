<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTLV_DAY_WINDOWS[$view];
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utlv_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utlv_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utlv_day_card($view, $date); ?>
        <?php echo utlv_intro($view); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
