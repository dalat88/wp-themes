<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = SKB_DAY_WINDOWS[$view];
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], skb_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo skb_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo skb_day_card($view, $date); ?>
        <?php echo skb_intro($view); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
