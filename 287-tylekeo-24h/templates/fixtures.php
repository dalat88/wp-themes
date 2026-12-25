<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TLH_DAY_WINDOWS[$view];
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tlh_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tlh_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tlh_day_card($view, $date); ?>
        <?php echo tlh_intro($view); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
