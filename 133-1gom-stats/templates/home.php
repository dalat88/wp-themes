<?php
defined('ABSPATH') || exit;
GOST_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.gost_today('Ymd').'.json']);
$ctx=gost_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(gost_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],gost_league_rank($leagues[$m['league']]??gost_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>gost_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>gost_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="gost-outer gost-desk">
<header class="gost-cap"><div><small>1GOM Stats &nbsp; / &nbsp; <?php echo esc_html(gost_date_label(gost_today('Ymd'))); ?></small><h2>Thống kê bàn thắng</h2></div><a href="<?php echo esc_url(gost_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<?php $hist=array_fill(0,6,0);$total=$draws=0;
foreach($done as $m){$score=gost_score($m);$goals=array_sum($score);$total+=$goals;$hist[min(5,$goals)]++;$draws+=(int)($score[0]==$score[1]);}
usort($done,fn($a,$b)=>array_sum(gost_score($b))<=>array_sum(gost_score($a))); ?>
<div class="gost-kpis"><?php foreach(['Đã kết thúc'=>count($done),'Bàn thắng'=>$total,'Bàn mỗi trận'=>$done?number_format_i18n($total/count($done),2):'—','Trận hòa'=>$draws] as $label=>$v): ?><div><?php echo esc_html($label); ?><b><?php echo esc_html($v); ?></b></div><?php endforeach; ?></div>
<div class="gost-analysis"><section><h2>Số trận theo tổng bàn</h2><div class="gost-chart"><?php foreach($hist as $n=>$v): ?><div><strong><?php echo $v; ?></strong><i style="height:<?php echo round(150*$v/max(1,max($hist))); ?>px"></i><small><?php echo $n===5?'5+':$n; ?> bàn</small></div><?php endforeach; ?></div></section>
<aside><h2>Nhiều bàn nhất</h2><?php gost_tickets($done,$leagues,2); ?></aside></div>
<?php gost_board($done,$leagues,'Các trận đã kết thúc'); ?>

<?php echo gost_intro('home'); ?>
</div>
<?php get_footer();
