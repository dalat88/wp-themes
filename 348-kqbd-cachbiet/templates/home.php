<?php
defined('ABSPATH') || exit;
$ctx = kzca_ctx();
$feed = $ctx['data'];
$today = kzca_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzca_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzca_match_feed('fixtures/'.kzca_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzca_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzca_score($m);$label=$score?implode(' – ',$score):kzca_time($m['ts']);
    $team=fn($t)=>kzca_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzca-pair" href="'.esc_url(kzca_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzca_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzca_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzca_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzca_today('d/m',-1).' và '.kzca_today('d/m');
if(!$past)echo kzca_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzca-outer kzca-desk kzca-cachbiet">
<header class="kzca-foreword"><div><small>KQBD Cách Biệt · <?php echo esc_html($scope); ?></small><h2>Khoảng cách tỷ số</h2></div><a href="<?php echo esc_url(kzca_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $margin=fn($m)=>abs($m['gh']-$m['ga']); ?>
<div class="kzca-split"><?php foreach(['Cách biệt một bàn'=>array_filter($past,fn($m)=>$margin($m)===1),'Từ ba bàn trở lên'=>array_filter($past,fn($m)=>$margin($m)>=3)] as $name=>$list): ?><section class="kzca-container"><h3><?php echo esc_html($name); ?></h3><?php foreach(array_slice($list,0,5) as $m)$line($m,$tag($m).' · Cách biệt '.$margin($m));if(!$list)echo kzca_empty('Chưa có trận phù hợp.'); ?></section><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo kzca_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzca-section" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzca-section-crown">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzca_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzca-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzca_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzca_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzca_filters($count); ?>
                <div class="kzca-section-core kzca-sets"><?php echo kzca_match_groups(kzca_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo kzca_intro('home'); get_footer();