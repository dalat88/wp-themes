<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KBO_DAY_WINDOWS[$view];
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kbo_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kbo_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kbo_day_card($view, $date); ?>
        <?php echo kbo_intro($view); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
