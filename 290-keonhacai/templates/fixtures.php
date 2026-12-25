<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNC_DAY_WINDOWS[$view];
get_header();
?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knc_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knc_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knc_day_card($view, $date); ?>
        <?php echo knc_intro($view); ?>
    </div>
    <aside class="knc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
