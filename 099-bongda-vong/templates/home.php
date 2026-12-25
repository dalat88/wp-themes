<?php
defined('ABSPATH') || exit;
$ctx = bzvo_ctx();
$feed = $ctx['data'];
$today = bzvo_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzvo_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzvo_match_feed('fixtures/'.bzvo_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzvo_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzvo_score($m);$label=$score?implode(' – ',$score):bzvo_time($m['ts']);
    $team=fn($t)=>bzvo_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzvo-couple" href="'.esc_url(bzvo_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzvo_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzvo_date_label($today);
?>
<div class="bzvo-envelope bzvo-desk bzvo-vong">
<header class="bzvo-foreword"><div><small>Bóng Đá Vòng · <?php echo esc_html($scope); ?></small><h2>Theo dõi vòng đấu</h2></div><a href="<?php echo esc_url(bzvo_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $rounds=[];foreach($games as $m)if($m['round'])$rounds[($leagues[$m['league']]['short']??'').' · '.bzvo_round($m['round'])][]=$m;uasort($rounds,fn($a,$b)=>count($b)<=>count($a)); ?>
<div class="bzvo-plates"><?php foreach(array_slice($rounds,0,3,true) as $r=>$list): ?><section class="bzvo-cabinet"><h3><?php echo esc_html($r); ?></h3><?php $board($list); ?></section><?php endforeach;if(!$rounds)echo bzvo_empty('Chưa có thông tin vòng đấu.'); ?></div>
<?php if(is_wp_error($feed)):echo bzvo_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzvo-sheet" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzvo-sheet-lintel">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzvo_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzvo-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzvo_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzvo_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzvo_filters($count); ?>
                <div class="bzvo-sheet-inner bzvo-batches"><?php echo bzvo_match_groups(bzvo_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo bzvo_intro('home'); ?>
</div><?php get_footer();