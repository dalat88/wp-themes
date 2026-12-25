<?php
defined('ABSPATH') || exit;
$ctx = bzde_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZDE_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzde-envelope bzde-lattice">
    <div class="bzde-listfeed">
        <?php echo bzde_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzde_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzde_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzde_day_card($view, $date); ?>
        <?php echo bzde_intro($view); ?>
    </div>
    <aside class="bzde-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
