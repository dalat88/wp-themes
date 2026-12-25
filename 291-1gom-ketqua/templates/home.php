<?php
defined('ABSPATH') || exit;
GOKQ_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.gokq_today('Ymd').'.json']);
$ctx=gokq_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(gokq_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],gokq_league_rank($leagues[$m['league']]??gokq_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>gokq_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>gokq_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="gokq-casing gokq-desk">
<header class="gokq-cap"><div><small>1GOM Kết Quả &nbsp; / &nbsp; <?php echo esc_html(gokq_date_label(gokq_today('Ymd'))); ?></small><h2>Bảng kết quả</h2></div><a href="<?php echo esc_url(gokq_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<div class="gokq-resultsheet"><?php gokq_tickets($done,$leagues,6); ?></div>
<?php gokq_board($done,$leagues,'Kết quả theo giải'); ?>

</div>
<?php echo gokq_intro('home'); get_footer();
