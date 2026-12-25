<?php
defined('ABSPATH') || exit;
$ctx = kztg_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZTG_DAY_WINDOWS[$view];
get_header();
?>
<div class="kztg-shellbox kztg-mesh">
    <div class="kztg-flow">
        <?php echo kztg_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kztg_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kztg_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kztg_day_card($view, $date); ?>
        <?php echo kztg_intro($view); ?>
    </div>
    <aside class="kztg-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
