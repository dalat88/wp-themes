<?php
defined('ABSPATH') || exit;
$ctx = knah_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNAH_DAY_WINDOWS[$view];
get_header();
?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knah_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knah_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knah_day_card($view, $date); ?>
        <?php echo knah_intro($view); ?>
    </div>
    <aside class="knah-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
