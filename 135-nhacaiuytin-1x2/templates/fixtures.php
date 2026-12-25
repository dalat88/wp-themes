<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTMW_DAY_WINDOWS[$view];
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utmw_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utmw_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utmw_day_card($view, $date); ?>
        <?php echo utmw_intro($view); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
