<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNP_DAY_WINDOWS[$view];
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knp_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knp_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knp_day_card($view, $date); ?>
        <?php echo knp_intro($view); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
