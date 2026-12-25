<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kna_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kna_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kna_odds_card($date); ?>
        <?php echo kna_intro('odds'); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
