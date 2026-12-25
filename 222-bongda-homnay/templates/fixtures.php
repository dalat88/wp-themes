<?php
defined('ABSPATH') || exit;
$ctx = bdhn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = BDHN_DAY_WINDOWS[$view];
get_header();
?>
<div class="bdhn-shellbox bdhn-matrix">
    <div class="bdhn-newsline">
        <?php echo bdhn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], bdhn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo bdhn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo bdhn_day_card($view, $date); ?>
        <?php echo bdhn_intro($view); ?>
    </div>
    <aside class="bdhn-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
