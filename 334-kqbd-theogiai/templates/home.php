<?php
defined('ABSPATH') || exit;
$ctx = kztg_ctx();
$feed = $ctx['data'];
$today = kztg_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kztg_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kztg_match_feed('fixtures/'.kztg_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kztg_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kztg_score($m);$label=$score?implode(' – ',$score):kztg_time($m['ts']);
    $team=fn($t)=>kztg_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kztg-twin" href="'.esc_url(kztg_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kztg_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kztg_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kztg_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kztg_today('d/m',-1).' và '.kztg_today('d/m');
if(!$past)echo kztg_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kztg-shellbox kztg-desk kztg-theogiai">
<header class="kztg-leadin"><div><small>KQBD Theo Giải · <?php echo esc_html($scope); ?></small><h2>Sổ kết quả từng giải</h2></div><a href="<?php echo esc_url(kztg_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $cups=[];foreach($past as $m)$cups[$m['league']][]=$m;uasort($cups,fn($a,$b)=>count($b)<=>count($a)); ?>
<div class="kztg-blocks kztg-scrollbox"><?php foreach(array_values($cups) as $i=>$list): ?><details <?php if($i<3)echo 'open'; ?>><summary><?php echo esc_html($leagues[$list[0]['league']]['short']??'Giải đấu').' · '.count($list).' trận'; ?></summary><?php $board($list,count($list)); ?></details><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo kztg_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kztg-pane" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kztg-pane-upperbar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kztg_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kztg-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kztg_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kztg_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kztg_filters($count); ?>
                <div class="kztg-pane-inner kztg-sets"><?php echo kztg_match_groups(kztg_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo kztg_intro('home'); get_footer();