<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TLN_DAY_WINDOWS[$view];
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tln_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tln_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tln_day_card($view, $date); ?>
        <?php echo tln_intro($view); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
