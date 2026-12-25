<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKKQ_DAY_WINDOWS[$view];
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skkq_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skkq_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skkq_day_card($view, $date); ?>
        <?php echo skkq_intro($view); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
