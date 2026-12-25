<?php
defined('ABSPATH') || exit;
$ctx = kf_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KF_DAY_WINDOWS[$view];
get_header();
?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php echo kf_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kf_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kf_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kf_day_card($view, $date); ?>
        <?php echo kf_intro($view); ?>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
