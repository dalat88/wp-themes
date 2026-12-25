<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
$date = $ctx['date'];
[$from, $to, $default] = KQB_DAY_WINDOWS['odds'];
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], kqb_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo kqb_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo kqb_odds_card($date); ?>
        <?php echo kqb_intro('odds'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
