<?php
defined('ABSPATH') || exit;
$ctx = bzar_ctx();
$feed = $ctx['data'];
$today = bzar_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzar_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzar_match_feed('fixtures/'.bzar_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzar_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzar_score($m);$label=$score?implode(' – ',$score):bzar_time($m['ts']);
    $team=fn($t)=>bzar_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzar-couple" href="'.esc_url(bzar_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzar_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzar_date_label($today);
?>
<div class="bzar-envelope bzar-desk bzar-arena">
<header class="bzar-opening"><div><small>Bóng Đá Arena · <?php echo esc_html($scope); ?></small><h2>Tâm điểm hôm nay</h2></div><a href="<?php echo esc_url(bzar_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $lead=array_filter($games,fn($m)=>bzar_state($m)!=='unk');usort($lead,fn($a,$b)=>[$b['hot'],$b['detail']]<=>[$a['hot'],$a['detail']]); ?>
<?php if($lead): ?><div class="bzar-split"><section class="bzar-pitch"><?php $line($lead[0],$tag($lead[0])); ?></section>
<aside><?php $board(array_slice($lead,1),4); ?></aside></div><?php endif; ?>
<?php if(is_wp_error($feed)):echo bzar_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzar-pane" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzar-pane-titlebar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzar_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzar-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzar_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzar_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzar_filters($count); ?>
                <div class="bzar-pane-bulk bzar-sets"><?php echo bzar_match_groups(bzar_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo bzar_intro('home'); get_footer();