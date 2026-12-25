<?php
defined('ABSPATH') || exit;
$ctx = md_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = MD_DAY_WINDOWS[$view];
get_header();
?>
<div class="md-envelope md-mosaic">
    <div class="md-listfeed">
        <?php echo md_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], md_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo md_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo md_day_card($view, $date); ?>
        <?php echo md_intro($view); ?>
    </div>
    <aside class="md-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
