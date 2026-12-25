<?php
defined('ABSPATH') || exit;
$ctx = kzlu_ctx();
$feed = $ctx['data'];
$today = kzlu_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzlu_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzlu_match_feed('fixtures/'.kzlu_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzlu_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzlu_score($m);$label=$score?implode(' – ',$score):kzlu_time($m['ts']);
    $team=fn($t)=>kzlu_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzlu-two" href="'.esc_url(kzlu_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzlu_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzlu_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzlu_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzlu_today('d/m',-1).' và '.kzlu_today('d/m');
if(!$past)echo kzlu_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzlu-envelope kzlu-desk kzlu-luoi">
<header class="kzlu-leadin"><div><small>KQBD Lưới · <?php echo esc_html($scope); ?></small><h2>Những trận nhiều bàn</h2></div><a href="<?php echo esc_url(kzlu_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $total=fn($m)=>$m['gh']+$m['ga'];usort($past,fn($a,$b)=>$total($b)<=>$total($a)); ?>
<section class="kzlu-cabinet"><?php foreach(array_slice($past,0,6) as $m): ?><div class="kzlu-bars"><?php $line($m,$tag($m)); ?><meter min="0" max="<?php echo max(1,$total($past[0])); ?>" value="<?php echo $total($m); ?>"></meter><b><?php echo $total($m); ?> bàn</b></div><?php endforeach; ?></section>
<?php if(is_wp_error($feed)):echo kzlu_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzlu-sheet" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzlu-sheet-crown">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzlu_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzlu-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzlu_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzlu_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzlu_filters($count); ?>
                <div class="kzlu-sheet-bulk kzlu-sets"><?php echo kzlu_match_groups(kzlu_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo kzlu_intro('home'); get_footer();