<?php
defined('ABSPATH') || exit;
$ctx = kzcn_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KZCN_DAY_WINDOWS[$view];
get_header();
?>
<div class="kzcn-envelope kzcn-mesh">
    <div class="kzcn-listfeed">
        <?php echo kzcn_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], kzcn_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo kzcn_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo kzcn_day_card($view, $date); ?>
        <?php echo kzcn_intro($view); ?>
    </div>
    <aside class="kzcn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
