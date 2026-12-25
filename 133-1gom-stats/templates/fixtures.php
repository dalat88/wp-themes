<?php
defined('ABSPATH') || exit;
$ctx = gost_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOST_DAY_WINDOWS[$view];
get_header();
?>
<div class="gost-outer gost-matrix">
    <div class="gost-listfeed">
        <?php echo gost_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gost_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gost_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gost_day_card($view, $date); ?>
        <?php echo gost_intro($view); ?>
    </div>
    <aside class="gost-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
