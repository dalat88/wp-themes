<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = NCT_DAY_WINDOWS[$view];
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], nct_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo nct_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo nct_day_card($view, $date); ?>
        <?php echo nct_intro($view); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
