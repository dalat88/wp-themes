<?php
defined('ABSPATH') || exit;
$ctx = gokq_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOKQ_DAY_WINDOWS[$view];
get_header();
?>
<div class="gokq-casing gokq-layout">
    <div class="gokq-flow">
        <?php echo gokq_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gokq_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gokq_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gokq_day_card($view, $date); ?>
        <?php echo gokq_intro($view); ?>
    </div>
    <aside class="gokq-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
