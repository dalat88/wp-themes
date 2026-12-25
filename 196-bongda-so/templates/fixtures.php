<?php
defined('ABSPATH') || exit;
$ctx = bdso_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDSO_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdso-envelope bdso-lattice">
    <div class="bdso-roll">
        <?php echo bdso_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdso_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdso_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdso_day_card($view, $date); ?>
        <?php echo bdso_intro($view); ?>
    </div>
    <aside class="bdso-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
