<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TNU_DAY_WINDOWS[$view];
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tnu_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tnu_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tnu_day_card($view, $date); ?>
        <?php echo tnu_intro($view); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
