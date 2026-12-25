<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = MCN_DAY_WINDOWS[$view];
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], mcn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo mcn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo mcn_day_card($view, $date); ?>
        <?php echo mcn_intro($view); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
