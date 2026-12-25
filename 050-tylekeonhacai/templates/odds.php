<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TLN_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tln_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tln_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tln_odds_card($date); ?>
        <?php echo tln_intro('odds'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
