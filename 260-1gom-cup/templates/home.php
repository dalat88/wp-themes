<?php
defined('ABSPATH') || exit;
GOCU_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.gocu_today('Ymd').'.json']);
$ctx=gocu_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(gocu_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],gocu_league_rank($leagues[$m['league']]??gocu_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>gocu_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>gocu_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="gocu-envelope gocu-desk">
<header class="gocu-cap"><div><small>1GOM Cup &nbsp; / &nbsp; <?php echo esc_html(gocu_date_label(gocu_today('Ymd'))); ?></small><h2>Sân cỏ các giải</h2></div><a href="<?php echo esc_url(gocu_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<?php $groups=gocu_group_by_league($matches,$leagues); ?>
<nav class="gocu-countries"><?php foreach(array_slice($groups,0,12) as $g): $l=$g['league']; ?>
<a href="<?php echo esc_url(gocu_league_url($l)); ?>"><?php echo gocu_img('leagues',$l['id'],$l['name'],40); ?><b><?php echo esc_html($l['name']); ?></b><span><?php echo count($g['matches']); ?> trận ↗</span></a>
<?php endforeach; ?></nav>
<?php gocu_board($matches,$leagues,'Trận theo giải đấu'); ?>

</div>
<?php echo gocu_intro('home'); get_footer();
