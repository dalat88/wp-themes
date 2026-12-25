<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNA_DAY_WINDOWS[$view];
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kna_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kna_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kna_day_card($view, $date); ?>
        <?php echo kna_intro($view); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
