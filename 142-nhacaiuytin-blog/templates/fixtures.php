<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = NCB_DAY_WINDOWS[$view];
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ncb_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ncb_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ncb_day_card($view, $date); ?>
        <?php echo ncb_intro($view); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
