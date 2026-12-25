<?php
defined('ABSPATH') || exit;
$ctx = bdli_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDLI_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdli-shellbox bdli-gridbox">
    <div class="bdli-flow">
        <?php echo bdli_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdli_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdli_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdli_day_card($view, $date); ?>
        <?php echo bdli_intro($view); ?>
    </div>
    <aside class="bdli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
