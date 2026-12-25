<?php
defined('ABSPATH') || exit;
$ctx = bdtn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDTN_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdtn-casing bdtn-gridbox">
    <div class="bdtn-channel">
        <?php echo bdtn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdtn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdtn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdtn_day_card($view, $date); ?>
        <?php echo bdtn_intro($view); ?>
    </div>
    <aside class="bdtn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
