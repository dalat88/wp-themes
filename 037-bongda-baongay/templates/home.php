<?php
defined('ABSPATH') || exit;
$ctx = bzba_ctx();
$feed = $ctx['data'];
$today = bzba_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzba_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzba_match_feed('fixtures/'.bzba_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzba_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzba_score($m);$label=$score?implode(' – ',$score):bzba_time($m['ts']);
    $team=fn($t)=>bzba_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzba-twin" href="'.esc_url(bzba_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzba_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$top=bzba_featured();
$pick=function($list,$day)use($top){
    $list=array_values(array_filter($list,fn($m)=>!in_array(bzba_state($m),['off','unk'],true)&&(bzba_score($m)||$m['ts']>time()-HOUR_IN_SECONDS)));
    $rank=fn($m)=>[$day===0?(int)!in_array(bzba_state($m),['live','ht'],true):0,$day===0?(int)(bzba_state($m)==='done'):0,isset($top[$m['league']])?0:1,(int)!$m['hot'],$day===0&&bzba_state($m)==='done'?-$m['ts']:$m['ts']];
    usort($list,fn($a,$b)=>$rank($a)<=>$rank($b));
    $list=array_slice($list,0,5);
    usort($list,fn($a,$b)=>$a['ts']<=>$b['ts']);
    return $list;
};
$scope=bzba_date_label($today);
?>
<div class="bzba-envelope bzba-desk bzba-baongay">
<header class="bzba-preface"><div><small>Bóng Đá Ba Ngày · <?php echo esc_html($scope); ?></small><h2>Ba ngày sân cỏ</h2></div><a href="<?php echo esc_url(bzba_url('results')); ?>">Xem kết quả ↗</a></header>
<div class="bzba-tilebox"><?php foreach([['Hôm qua',-1,$other(-1)],['Hôm nay',0,$games],['Ngày mai',1,$other(1)]] as [$name,$day,$list]): ?>
<section class="bzba-container"><h3><?php echo esc_html($name).' · '.count($list).' trận'; ?></h3><?php $board($pick($list,$day)); ?></section><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo bzba_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzba-module" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzba-module-toprow">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzba_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzba-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzba_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzba_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzba_filters($count); ?>
                <div class="bzba-module-core bzba-sets"><?php echo bzba_match_groups(bzba_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; echo bzba_intro('home'); ?></div><?php get_footer();