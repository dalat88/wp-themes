<?php
defined('ABSPATH') || exit;
$ctx = bdvn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDVN_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdvn-shellbox bdvn-lattice">
    <div class="bdvn-newsline">
        <?php echo bdvn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdvn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdvn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdvn_day_card($view, $date); ?>
        <?php echo bdvn_intro($view); ?>
    </div>
    <aside class="bdvn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
