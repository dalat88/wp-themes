<?php
defined('ABSPATH') || exit;
GOHU_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.gohu_today('Ymd').'.json']);
$ctx=gohu_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(gohu_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],gohu_league_rank($leagues[$m['league']]??gohu_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>gohu_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>gohu_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="gohu-casing gohu-desk">
<header class="gohu-cap"><div><small>1GOM Hub &nbsp; / &nbsp; <?php echo esc_html(gohu_date_label(gohu_today('Ymd'))); ?></small><h2>Toàn cảnh hôm nay</h2></div><a href="<?php echo esc_url(gohu_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<?php $streams=gohu_channels();$es=gohu_esports_events(); ?>
<nav class="gohu-hubnav">
<?php foreach([['live','ball','Đang đá',count($live)],['stream','play','Kênh phát',count($streams)],['esports','pad','Esports trực tiếp',count($es['live'])],['lottery','ticket','Kết quả xổ số','↗']] as [$url,$icon,$label,$val]): ?>
<a href="<?php echo esc_url(gohu_url($url)); ?>"><?php echo gohu_icon($icon); ?><span><?php echo esc_html($label); ?></span><b><?php echo esc_html($val); ?></b></a>
<?php endforeach; ?></nav>
<div class="gohu-stage" data-live-date="<?php echo esc_attr(gohu_today('Ymd')); ?>">
<?php gohu_tickets($live?:($next?:$done),$leagues,1); ?>
<aside><h2>Sắp phát</h2><?php gohu_airlist(gohu_coming(),4); ?></aside></div>
<?php gohu_board($matches,$leagues); ?>

</div>
<?php echo gohu_intro('home'); get_footer();
