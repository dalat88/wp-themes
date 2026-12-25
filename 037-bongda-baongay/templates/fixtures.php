<?php
defined('ABSPATH') || exit;
$ctx = bzba_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZBA_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzba_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzba_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzba_day_card($view, $date); ?>
        <?php echo bzba_intro($view); ?>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
