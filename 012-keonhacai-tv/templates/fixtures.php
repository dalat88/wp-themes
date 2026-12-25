<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNT_DAY_WINDOWS[$view];
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knt_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knt_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knt_day_card($view, $date); ?>
        <?php echo knt_intro($view); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
