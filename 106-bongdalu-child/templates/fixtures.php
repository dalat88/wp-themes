<?php
defined('ABSPATH') || exit;
$ctx = bdl_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDL_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdl-shellbox bdl-layout">
    <div class="bdl-channel">
        <?php echo bdl_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdl_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdl_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdl_day_card($view, $date); ?>
        <?php echo bdl_intro($view); ?>
    </div>
    <aside class="bdl-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
