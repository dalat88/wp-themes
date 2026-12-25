<?php
defined('ABSPATH') || exit;
$ctx = goar_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOAR_DAY_WINDOWS['odds'];
get_header();
?>
<div class="goar-holder goar-mesh">
    <div class="goar-roll">
        <?php echo goar_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], goar_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo goar_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo goar_odds_card($date); ?>
        <?php echo goar_intro('odds'); ?>
    </div>
    <aside class="goar-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
