<?php
defined('ABSPATH') || exit;
$ctx = kzca_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZCA_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzca-outer kzca-lattice">
    <div class="kzca-channel">
        <?php echo kzca_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzca_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzca_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzca_day_card($view, $date); ?>
        <?php echo kzca_intro($view); ?>
    </div>
    <aside class="kzca-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
