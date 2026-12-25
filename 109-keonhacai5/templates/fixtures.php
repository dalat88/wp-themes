<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNM_DAY_WINDOWS[$view];
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knm_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knm_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knm_day_card($view, $date); ?>
        <?php echo knm_intro($view); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
