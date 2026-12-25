<?php
defined('ABSPATH') || exit;
$ctx = goli_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOLI_DAY_WINDOWS[$view];
get_header();
?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php echo goli_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], goli_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo goli_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo goli_day_card($view, $date); ?>
        <?php echo goli_intro($view); ?>
    </div>
    <aside class="goli-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
