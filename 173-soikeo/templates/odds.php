<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
$date = $ctx['date'];
[$from, $to, $default] = SKB_DAY_WINDOWS['odds'];
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], skb_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo skb_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo skb_odds_card($date); ?>
        <?php echo skb_intro('odds'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
