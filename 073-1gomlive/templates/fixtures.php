<?php
defined('ABSPATH') || exit;
$ctx = gml_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GML_DAY_WINDOWS[$view];
get_header();
?>
<div class="gml-container gml-matrix">
    <div class="gml-listfeed">
        <?php echo gml_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gml_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gml_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gml_day_card($view, $date); ?>
        <?php echo gml_intro($view); ?>
    </div>
    <aside class="gml-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
