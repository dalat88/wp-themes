<?php
defined('ABSPATH') || exit;
$ctx = bzqg_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZQG_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzqg-casing bzqg-lattice">
    <div class="bzqg-listfeed">
        <?php echo bzqg_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzqg_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzqg_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzqg_day_card($view, $date); ?>
        <?php echo bzqg_intro($view); ?>
    </div>
    <aside class="bzqg-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
