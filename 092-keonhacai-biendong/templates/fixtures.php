<?php
defined('ABSPATH') || exit;
$ctx = knbd_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNBD_DAY_WINDOWS[$view];
get_header();
?>
<div class="knbd-envelope knbd-mesh">
    <div class="knbd-roll">
        <?php echo knbd_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knbd_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knbd_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knbd_day_card($view, $date); ?>
        <?php echo knbd_intro($view); ?>
    </div>
    <aside class="knbd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
