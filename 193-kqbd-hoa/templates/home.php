<?php
defined('ABSPATH') || exit;
$ctx = kzho_ctx();
$feed = $ctx['data'];
$today = kzho_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzho_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzho_match_feed('fixtures/'.kzho_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzho_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzho_score($m);$label=$score?implode(' – ',$score):kzho_time($m['ts']);
    $team=fn($t)=>kzho_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzho-two" href="'.esc_url(kzho_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzho_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzho_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzho_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzho_today('d/m',-1).' và '.kzho_today('d/m');
if(!$past)echo kzho_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzho-container kzho-desk kzho-hoa">
<header class="kzho-foreword"><div><small>KQBD Hòa · <?php echo esc_html($scope); ?></small><h2>Các trận bất phân thắng bại</h2></div><a href="<?php echo esc_url(kzho_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $ties=[];foreach($past as $m)if($m['gh']===$m['ga'])$ties[$m['gh']][]=$m;ksort($ties); ?>
<div class="kzho-belt"><?php foreach($ties as $g=>$list): ?><section class="kzho-cabinet"><h3><?php echo "$g – $g"; ?></h3><?php $board($list,4); ?></section><?php endforeach;if(!$ties)echo kzho_empty('Chưa có trận hòa.'); ?></div>
<?php if(is_wp_error($feed)):echo kzho_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzho-pane" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzho-pane-upperbar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzho_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzho-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzho_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzho_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzho_filters($count); ?>
                <div class="kzho-pane-middle kzho-bunches"><?php echo kzho_match_groups(kzho_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo kzho_intro('home'); ?>
</div><?php get_footer();