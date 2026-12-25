<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = TSH_DAY_WINDOWS[$view];
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], tsh_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo tsh_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo tsh_day_card($view, $date); ?>
        <?php echo tsh_intro($view); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
