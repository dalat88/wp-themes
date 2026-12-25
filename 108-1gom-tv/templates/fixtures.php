<?php
defined('ABSPATH') || exit;
$ctx = gotv_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOTV_DAY_WINDOWS[$view];
get_header();
?>
<div class="gotv-container gotv-mosaic">
    <div class="gotv-listfeed">
        <?php echo gotv_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gotv_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gotv_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gotv_day_card($view, $date); ?>
        <?php echo gotv_intro($view); ?>
    </div>
    <aside class="gotv-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
