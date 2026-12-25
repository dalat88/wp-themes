<?php
defined('ABSPATH') || exit;
$ctx = bdtv_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDTV_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdtv-container bdtv-mesh">
    <div class="bdtv-listfeed">
        <?php echo bdtv_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdtv_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdtv_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdtv_day_card($view, $date); ?>
        <?php echo bdtv_intro($view); ?>
    </div>
    <aside class="bdtv-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
