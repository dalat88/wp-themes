<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKTS_DAY_WINDOWS[$view];
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skts_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skts_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skts_day_card($view, $date); ?>
        <?php echo skts_intro($view); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
