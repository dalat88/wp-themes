<?php
defined('ABSPATH') || exit;
GOTV_API::prefetch(['video/livestream.json','video/all.json','leagues.json','odds/'.gotv_today('Ymd').'.json']);
$ctx=gotv_ctx();
$feed=$ctx['data'];
$matches=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($matches,fn($a,$b)=>$a['ts']<=>$b['ts']);
$live=array_values(array_filter($matches,fn($m)=>in_array(gotv_state($m),['live','ht'],true)));
$priority=static fn($m)=>[!$m['hot'],gotv_league_rank($leagues[$m['league']]??gotv_league_record(['id'=>$m['league']])),$m['ts']];
usort($live,static fn($a,$b)=>$priority($a)<=>$priority($b));
$next=array_values(array_filter($matches,fn($m)=>gotv_state($m)==='ns'&&$m['ts']>time()));
$done=array_reverse(array_values(array_filter($matches,fn($m)=>gotv_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga']))));
get_header();
?>
<div class="gotv-container gotv-desk">
<header class="gotv-cap"><div><small>1GOM TV &nbsp; / &nbsp; <?php echo esc_html(gotv_date_label(gotv_today('Ymd'))); ?></small><h2>Kênh đang phát</h2></div><a href="<?php echo esc_url(gotv_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<?php $channels=gotv_channels(); ?>
<section class="gotv-studio"><?php if(!$channels)echo gotv_empty('Chưa có kênh đang phát.');foreach(array_slice($channels,0,5) as $e)echo gotv_stream_card($e); ?></section>
<div class="gotv-split"><section><h2>Tiếp theo trên sóng</h2><?php gotv_airlist(gotv_coming()); ?></section>
<aside data-live-date="<?php echo esc_attr(gotv_today('Ymd')); ?>"><h2>Tỷ số sân cỏ</h2><?php gotv_tickets($live?:$done,$leagues,3); ?></aside></div>

<?php echo gotv_intro('home'); ?>
</div>
<?php get_footer();
