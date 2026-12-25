<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = NCC_DAY_WINDOWS[$view];
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ncc_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ncc_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ncc_day_card($view, $date); ?>
        <?php echo ncc_intro($view); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
