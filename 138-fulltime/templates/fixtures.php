<?php
defined('ABSPATH') || exit;
$ctx = ft_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = FT_DAY_WINDOWS[$view];
get_header();
?>
<div class="ft-casing ft-mesh">
    <div class="ft-listfeed">
        <?php echo ft_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], ft_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo ft_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo ft_day_card($view, $date); ?>
        <?php echo ft_intro($view); ?>
    </div>
    <aside class="ft-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
