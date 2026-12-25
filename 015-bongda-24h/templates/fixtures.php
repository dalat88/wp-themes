<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDHH_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdhh_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdhh_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdhh_day_card($view, $date); ?>
        <?php echo bdhh_intro($view); ?>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
