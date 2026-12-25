<?php
defined('ABSPATH') || exit;
$ctx = kzho_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KZHO_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kzho-container kzho-mosaic">
    <div class="kzho-listfeed">
        <?php echo kzho_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kzho_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kzho_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kzho_odds_card($date); ?>
        <?php echo kzho_intro('odds'); ?>
    </div>
    <aside class="kzho-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
