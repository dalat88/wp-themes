<?php
defined('ABSPATH') || exit;
$ctx = gl_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = GL_DAY_WINDOWS[$view];
get_header();
?>
<div class="gl-holder gl-mesh">
    <div class="gl-channel">
        <?php echo gl_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], gl_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo gl_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo gl_day_card($view, $date); ?>
        <?php echo gl_intro($view); ?>
    </div>
    <aside class="gl-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
