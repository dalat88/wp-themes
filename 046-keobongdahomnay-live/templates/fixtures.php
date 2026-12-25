<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KBL_DAY_WINDOWS[$view];
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kbl_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kbl_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kbl_day_card($view, $date); ?>
        <?php echo kbl_intro($view); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
