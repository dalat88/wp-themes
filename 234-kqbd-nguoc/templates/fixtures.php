<?php
defined('ABSPATH') || exit;
$ctx = kzng_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZNG_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzng-casing kzng-mesh">
    <div class="kzng-roll">
        <?php echo kzng_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzng_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzng_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzng_day_card($view, $date); ?>
        <?php echo kzng_intro($view); ?>
    </div>
    <aside class="kzng-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
