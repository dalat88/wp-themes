<?php
defined('ABSPATH') || exit;
$ctx = gohu_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GOHU_DAY_WINDOWS[$view];
get_header();
?>
<div class="gohu-casing gohu-matrix">
    <div class="gohu-newsline">
        <?php echo gohu_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gohu_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gohu_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gohu_day_card($view, $date); ?>
        <?php echo gohu_intro($view); ?>
    </div>
    <aside class="gohu-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
