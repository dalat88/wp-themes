<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TLL_DAY_WINDOWS[$view];
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tll_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tll_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tll_day_card($view, $date); ?>
        <?php echo tll_intro($view); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
