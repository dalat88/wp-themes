<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TSK_DAY_WINDOWS[$view];
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tsk_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tsk_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tsk_day_card($view, $date); ?>
        <?php echo tsk_intro($view); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
