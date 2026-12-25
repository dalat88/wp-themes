<?php
defined('ABSPATH') || exit;
$ctx = kzho_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZHO_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzho-container kzho-mosaic">
    <div class="kzho-listfeed">
        <?php echo kzho_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzho_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzho_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzho_day_card($view, $date); ?>
        <?php echo kzho_intro($view); ?>
    </div>
    <aside class="kzho-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
