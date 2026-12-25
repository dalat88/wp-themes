<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
$date = $ctx['date'];
[$from, $to, $default] = TLS_DAY_WINDOWS['odds'];
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], tls_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo tls_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo tls_odds_card($date); ?>
        <?php echo tls_intro('odds'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
