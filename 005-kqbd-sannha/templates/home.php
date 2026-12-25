<?php
defined('ABSPATH') || exit;
$ctx = kzcn_ctx();
$feed = $ctx['data'];
$today = kzcn_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzcn_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzcn_match_feed('fixtures/'.kzcn_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzcn_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzcn_score($m);$label=$score?implode(' – ',$score):kzcn_time($m['ts']);
    $team=fn($t)=>kzcn_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzcn-double" href="'.esc_url(kzcn_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzcn_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzcn_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzcn_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzcn_today('d/m',-1).' và '.kzcn_today('d/m');
if(!$past)echo kzcn_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzcn-envelope kzcn-desk kzcn-sannha">
<header class="kzcn-starter"><div><small>KQBD Sân Nhà · <?php echo esc_html($scope); ?></small><h2>Kết quả của đội chủ nhà</h2></div><a href="<?php echo esc_url(kzcn_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $groups=['Chủ thắng'=>[],'Hòa'=>[],'Khách thắng'=>[]];foreach($past as $m)$groups[$m['gh']>$m['ga']?'Chủ thắng':($m['gh']===$m['ga']?'Hòa':'Khách thắng')][]=$m; ?>
<div class="kzcn-share"><?php foreach($groups as $name=>$list)if($list): ?><span style="flex:<?php echo count($list); ?>"><?php echo round(count($list)*100/count($past)); ?>%<small><?php echo esc_html($name); ?></small></span><?php endif; ?></div>
<div class="kzcn-tilebox"><?php foreach($groups as $name=>$list): ?><section><h3><?php echo esc_html($name).' · '.count($list); ?></h3><?php $board($list,3); ?></section><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo kzcn_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzcn-compartment" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzcn-compartment-heading">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzcn_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzcn-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzcn_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzcn_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzcn_filters($count); ?>
                <div class="kzcn-compartment-inner kzcn-batches"><?php echo kzcn_match_groups(kzcn_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?>
<?php echo kzcn_intro('home'); ?>
</div><?php get_footer();