<?php
defined('ABSPATH') || exit;
GOLI_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.goli_today('Ymd').'.json']);
$ctx=goli_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(goli_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],goli_league_rank($leagues[$m['league']]??goli_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>goli_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>goli_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="goli-container goli-desk">
<header class="goli-cap"><div><small>1GOM Lịch &nbsp; / &nbsp; <?php echo esc_html(goli_date_label(goli_today('Ymd'))); ?></small><h2>Lịch bóng lăn</h2></div><a href="<?php echo esc_url(goli_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<nav class="goli-week"><?php for($i=0;$i<7;$i++):$date=goli_today('Ymd',$i); ?><a href="<?php echo esc_url(goli_url('fixtures',$i?$date:'')); ?>"><?php echo esc_html(goli_date_label($date)); ?></a><?php endfor; ?></nav>
<?php $slots=[];foreach($next as $m)$slots[goli_time($m['ts'],'H:i')][]=$m;
if(!$slots)echo goli_empty('Hôm nay không còn trận sắp đá. Chọn ngày tiếp theo để xem lịch.');
foreach($slots as $hour=>$games): ?>
<section class="goli-timeslot"><h2><?php echo esc_html($hour); ?></h2><div><?php goli_tickets($games,$leagues,count($games)); ?></div></section>
<?php endforeach; ?>
<?php goli_board($matches,$leagues,'Tất cả trận hôm nay'); ?>

</div>
<?php echo goli_intro('home'); get_footer();
