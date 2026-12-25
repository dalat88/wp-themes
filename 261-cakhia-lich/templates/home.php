<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$todayList = ckli_matches_on($today);
get_header();
?>
<div class="ckli-wrap ckli-boardhome">
<div class="ckli-nameplate">
<div><small><?php echo esc_html(ckli_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckli_date_label($today,true)); ?></small>
<h1>Giờ bóng lăn</h1></div>
<button type="button" data-open-search class="ckli-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php ckli_calendar(-1,5); ?>
<div class="ckli-clockgrid">
<aside class="ckli-padbox"><h2>Giờ khởi tranh</h2>
<?php $slots=[]; foreach($todayList as $m) $slots[$m['time']][]=$m;
ksort($slots);foreach($slots as $time=>$rows) : ?>
<a class="ckli-tick" href="#hour-<?php echo esc_attr(str_replace(':','',$time)); ?>"><time><?php echo esc_html($time); ?></time><span><?php echo count($rows); ?> trận</span></a>
<?php endforeach; ?></aside>
<section class="ckli-lineup">
<?php if(!$slots) echo ckli_groups_html([]); foreach($slots as $time=>$rows) : ?>
<div id="hour-<?php echo esc_attr(str_replace(':','',$time)); ?>"><h2><?php echo esc_html($time); ?></h2><div class="ckli-timebox"><?php foreach($rows as $m) echo ckli_match_row($m); ?></div></div>
<?php endforeach; ?></section>
</div>

</div>
<?php get_footer();
