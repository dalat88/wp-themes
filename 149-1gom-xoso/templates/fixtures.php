<?php
defined('ABSPATH') || exit;
$ctx = goxs_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOXS_DAY_WINDOWS[$view];
get_header();
?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php echo goxs_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], goxs_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo goxs_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo goxs_day_card($view, $date); ?>
        <?php echo goxs_intro($view); ?>
    </div>
    <aside class="goxs-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
