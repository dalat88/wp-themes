<?php
defined('ABSPATH') || exit;
$ctx = kzlu_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZLU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzlu-envelope kzlu-mosaic">
    <div class="kzlu-flow">
        <?php echo kzlu_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzlu_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzlu_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzlu_odds_card($date); ?>
        <?php echo kzlu_intro('odds'); ?>
    </div>
    <aside class="kzlu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
