<?php
defined('ABSPATH') || exit;
$ctx = knpr_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNPR_DAY_WINDOWS[$view];
get_header();
?>
<div class="knpr-shellbox knpr-lattice">
    <div class="knpr-newsline">
        <?php echo knpr_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knpr_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knpr_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knpr_day_card($view, $date); ?>
        <?php echo knpr_intro($view); ?>
    </div>
    <aside class="knpr-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
