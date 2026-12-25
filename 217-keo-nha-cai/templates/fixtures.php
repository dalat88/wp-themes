<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNK_DAY_WINDOWS[$view];
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knk_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knk_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knk_day_card($view, $date); ?>
        <?php echo knk_intro($view); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
