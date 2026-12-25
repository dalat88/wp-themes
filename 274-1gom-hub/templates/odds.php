<?php
defined('ABSPATH') || exit;
$ctx = gohu_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GOHU_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gohu-casing gohu-matrix">
    <div class="gohu-newsline">
        <?php echo gohu_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gohu_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gohu_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gohu_odds_card($date); ?>
        <?php echo gohu_intro('odds'); ?>
    </div>
    <aside class="gohu-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
