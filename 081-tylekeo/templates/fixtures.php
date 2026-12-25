<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TLK_DAY_WINDOWS[$view];
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tlk_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tlk_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tlk_day_card($view, $date); ?>
        <?php echo tlk_intro($view); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
