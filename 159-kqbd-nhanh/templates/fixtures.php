<?php
defined('ABSPATH') || exit;
$ctx = kzna_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZNA_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzna_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzna_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzna_day_card($view, $date); ?>
        <?php echo kzna_intro($view); ?>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
