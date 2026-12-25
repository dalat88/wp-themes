<?php
defined('ABSPATH') || exit;
$ctx = knou_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNOU_DAY_WINDOWS[$view];
get_header();
?>
<div class="knou-container knou-mesh">
    <div class="knou-roll">
        <?php echo knou_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knou_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knou_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knou_day_card($view, $date); ?>
        <?php echo knou_intro($view); ?>
    </div>
    <aside class="knou-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
