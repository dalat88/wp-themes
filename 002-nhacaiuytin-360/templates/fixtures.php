<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = UTTS_DAY_WINDOWS[$view];
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], utts_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo utts_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo utts_day_card($view, $date); ?>
        <?php echo utts_intro($view); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
