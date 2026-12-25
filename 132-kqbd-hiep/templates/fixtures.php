<?php
defined('ABSPATH') || exit;
$ctx = kzhi_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZHI_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzhi-shellbox kzhi-mosaic">
    <div class="kzhi-channel">
        <?php echo kzhi_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzhi_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzhi_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzhi_day_card($view, $date); ?>
        <?php echo kzhi_intro($view); ?>
    </div>
    <aside class="kzhi-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
