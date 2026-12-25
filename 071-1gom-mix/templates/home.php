<?php
defined('ABSPATH') || exit;
GOMX_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.gomx_today('Ymd').'.json']);
$ctx=gomx_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(gomx_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],gomx_league_rank($leagues[$m['league']]??gomx_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>gomx_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>gomx_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="gomx-casing gomx-desk">
<header class="gomx-cap"><div><small>1GOM Mix &nbsp; / &nbsp; <?php echo esc_html(gomx_date_label(gomx_today('Ymd'))); ?></small><h2>Lịch phát đa môn</h2></div><a href="<?php echo esc_url(gomx_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<?php $sports=[];foreach(gomx_coming() as $e)$sports[$e['sport_label']][]=$e; ?>
<nav class="gomx-sportnav"><?php foreach(array_keys($sports) as $i=>$sport): ?><a href="#sport-<?php echo $i; ?>"><?php echo esc_html($sport); ?><b><?php echo count($sports[$sport]); ?></b></a><?php endforeach; ?></nav>
<div class="gomx-program"><?php if(!$sports)echo gomx_empty('Chưa có lịch phát.');foreach(array_values($sports) as $i=>$events): ?>
<section id="sport-<?php echo $i; ?>"><h2><?php echo esc_html(array_keys($sports)[$i]); ?></h2><?php gomx_airlist($events,5); ?></section>
<?php endforeach; ?></div>
<?php gomx_board($matches,$leagues); ?>

<?php echo gomx_intro('home'); ?>
</div>
<?php get_footer();
