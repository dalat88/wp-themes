<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTBI_DAY_WINDOWS[$view];
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utbi_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utbi_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utbi_day_card($view, $date); ?>
        <?php echo utbi_intro($view); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
