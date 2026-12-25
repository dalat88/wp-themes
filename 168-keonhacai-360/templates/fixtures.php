<?php
defined('ABSPATH') || exit;
$ctx = knts_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNTS_DAY_WINDOWS[$view];
get_header();
?>
<div class="knts-outer knts-mesh">
    <div class="knts-flow">
        <?php echo knts_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knts_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knts_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knts_day_card($view, $date); ?>
        <?php echo knts_intro($view); ?>
    </div>
    <aside class="knts-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
