<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDS_DAY_WINDOWS[$view];
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bds_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bds_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bds_day_card($view, $date); ?>
        <?php echo bds_intro($view); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
