<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKMW_DAY_WINDOWS[$view];
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skmw_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skmw_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skmw_day_card($view, $date); ?>
        <?php echo skmw_intro($view); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
