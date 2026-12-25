<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KNI_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kni_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kni_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kni_odds_card($date); ?>
        <?php echo kni_intro('odds'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
