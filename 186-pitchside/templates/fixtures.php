<?php
defined('ABSPATH') || exit;
$ctx = ps_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = PS_DAY_WINDOWS[$view];
get_header();
?>
<div class="ps-holder ps-mosaic">
    <div class="ps-channel">
        <?php echo ps_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ps_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ps_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ps_day_card($view, $date); ?>
        <?php echo ps_intro($view); ?>
    </div>
    <aside class="ps-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
