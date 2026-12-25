<?php
defined('ABSPATH') || exit;
$ctx = kzhn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZHN_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzhn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzhn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzhn_day_card($view, $date); ?>
        <?php echo kzhn_intro($view); ?>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
