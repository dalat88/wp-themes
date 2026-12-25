<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TLP_DAY_WINDOWS[$view];
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tlp_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tlp_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tlp_day_card($view, $date); ?>
        <?php echo tlp_intro($view); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
