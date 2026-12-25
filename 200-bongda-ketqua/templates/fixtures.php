<?php
defined('ABSPATH') || exit;
$ctx = bdkq_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDKQ_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdkq-casing bdkq-matrix">
    <div class="bdkq-flow">
        <?php echo bdkq_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdkq_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdkq_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdkq_day_card($view, $date); ?>
        <?php echo bdkq_intro($view); ?>
    </div>
    <aside class="bdkq-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
