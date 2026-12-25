<?php
defined('ABSPATH') || exit;
$ctx = kzlu_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZLU_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzlu-envelope kzlu-mosaic">
    <div class="kzlu-flow">
        <?php echo kzlu_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzlu_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzlu_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzlu_day_card($view, $date); ?>
        <?php echo kzlu_intro($view); ?>
    </div>
    <aside class="kzlu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
