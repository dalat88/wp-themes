<?php
defined('ABSPATH') || exit;
$ctx = gl_ctx();
$date = $ctx['date'];
[$from, $to, $default] = GL_DAY_WINDOWS['odds'];
get_header();
?>
<div class="gl-holder gl-mesh">
    <div class="gl-channel">
        <?php echo gl_page_top(array(array('Tỷ lệ kèo')), $ctx['title'], gl_seo_text('odds', 'short'), ' data-day-title'); ?>
        <?php echo gl_day_nav('odds', $date, $from, $to, $default); ?>
        <?php echo gl_odds_card($date); ?>
        <?php echo gl_intro('odds'); ?>
    </div>
    <aside class="gl-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
