<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = NWG_DAY_WINDOWS[$view];
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], nwg_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo nwg_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo nwg_day_card($view, $date); ?>
        <?php echo nwg_intro($view); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
