<?php
defined('ABSPATH') || exit;
$ctx = bzsa_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BZSA_DAY_WINDOWS[$view];
get_header();
?>
<div class="bzsa-envelope bzsa-layout">
    <div class="bzsa-flow">
        <?php echo bzsa_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bzsa_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bzsa_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bzsa_day_card($view, $date); ?>
        <?php echo bzsa_intro($view); ?>
    </div>
    <aside class="bzsa-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
