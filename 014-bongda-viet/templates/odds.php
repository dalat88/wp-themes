<?php
defined('ABSPATH') || exit;
$ctx = bdvn_ctx();
$date = $ctx['date'];
[$from, $to, $default] = BDVN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="bdvn-shellbox bdvn-lattice">
    <div class="bdvn-newsline">
        <?php echo bdvn_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], bdvn_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo bdvn_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo bdvn_odds_card($date); ?>
        <?php echo bdvn_intro('odds'); ?>
    </div>
    <aside class="bdvn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
