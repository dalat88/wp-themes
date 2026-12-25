<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TYL_DAY_WINDOWS[$view];
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tyl_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tyl_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tyl_day_card($view, $date); ?>
        <?php echo tyl_intro($view); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
