<?php
defined('ABSPATH') || exit;
$ctx = kzna_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZNA_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzna_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzna_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzna_odds_card($date); ?>
        <?php echo kzna_intro('odds'); ?>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
