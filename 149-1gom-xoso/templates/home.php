<?php
defined('ABSPATH') || exit;
GOXS_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.goxs_today('Ymd').'.json']);
$ctx=goxs_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(goxs_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],goxs_league_rank($leagues[$m['league']]??goxs_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>goxs_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>goxs_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="goxs-shellbox goxs-desk">
<header class="goxs-cap"><div><small>1GOM Xổ Số &nbsp; / &nbsp; <?php echo esc_html(goxs_date_label(goxs_today('Ymd'))); ?></small><h2>Kết quả ba miền</h2></div><a href="<?php echo esc_url(goxs_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<nav class="goxs-drawnav"><?php foreach(['ticket'=>'Dò vé số','lotstats'=>'Thống kê','lottery'=>'Tất cả kết quả'] as $view=>$label): ?><a href="<?php echo esc_url(goxs_url($view)); ?>"><?php echo esc_html($label); ?> ↗</a><?php endforeach; ?></nav>
<div class="goxs-draws"><?php foreach(['mb','mt','mn'] as $region){$draw=goxs_lot_region_draws($region,1)[0]??null;echo $draw?goxs_lot_card($draw):goxs_empty('Chưa có dữ liệu '.goxs_lottery_name($region));} ?></div>
<div class="goxs-viet"><?php foreach(array_keys(goxs_lot_vietlott_games()) as $game){$draw=goxs_lot_vl_draws($game,1)[0]??null;if($draw)echo goxs_lot_vl_card($draw);} ?></div>
<?php goxs_board($live?:$matches,$leagues,'Bóng đá hôm nay'); ?>

<?php echo goxs_intro('home'); ?>
</div>
<?php get_footer();
