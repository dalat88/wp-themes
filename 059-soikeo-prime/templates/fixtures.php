<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKPR_DAY_WINDOWS[$view];
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skpr_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skpr_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skpr_day_card($view, $date); ?>
        <?php echo skpr_intro($view); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
