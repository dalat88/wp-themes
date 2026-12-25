<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTOU_DAY_WINDOWS[$view];
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utou_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utou_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utou_day_card($view, $date); ?>
        <?php echo utou_intro($view); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
