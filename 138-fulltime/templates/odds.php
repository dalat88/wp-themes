<?php
defined('ABSPATH') || exit;
$ctx = ft_ctx();
$date = $ctx['date'];
[$from, $to, $default] = FT_DAY_WINDOWS['odds'];
get_header();
?>
<div class="ft-casing ft-mesh">
    <div class="ft-listfeed">
        <?php echo ft_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], ft_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo ft_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo ft_odds_card($date); ?>
        <?php echo ft_intro('odds'); ?>
    </div>
    <aside class="ft-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
