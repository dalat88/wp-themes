<?php
defined('ABSPATH') || exit;
$ctx = goar_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOAR_DAY_WINDOWS[$view];
get_header();
?>
<div class="goar-holder goar-mesh">
    <div class="goar-roll">
        <?php echo goar_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], goar_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo goar_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo goar_day_card($view, $date); ?>
        <?php echo goar_intro($view); ?>
    </div>
    <aside class="goar-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
