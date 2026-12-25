<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KBH_DAY_WINDOWS[$view];
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kbh_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kbh_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kbh_day_card($view, $date); ?>
        <?php echo kbh_intro($view); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
