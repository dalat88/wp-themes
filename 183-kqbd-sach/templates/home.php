<?php
defined('ABSPATH') || exit;
$ctx = kzsa_ctx();
$feed = $ctx['data'];
$today = kzsa_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzsa_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzsa_match_feed('fixtures/'.kzsa_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzsa_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzsa_score($m);$label=$score?implode(' – ',$score):kzsa_time($m['ts']);
    $team=fn($t)=>kzsa_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzsa-both" href="'.esc_url(kzsa_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzsa_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzsa_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzsa_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzsa_today('d/m',-1).' và '.kzsa_today('d/m');
if(!$past)echo kzsa_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzsa-envelope kzsa-desk kzsa-sach">
<header class="kzsa-leadin"><div><small>KQBD Sạch · <?php echo esc_html($scope); ?></small><h2>Giữ sạch lưới</h2></div><a href="<?php echo esc_url(kzsa_url('results')); ?>">Xem kết quả ↗</a></header>
<div class="kzsa-slabs"><?php foreach(['Chủ nhà thắng'=>fn($m)=>$m['gh']>0&&!$m['ga'],'Đội khách thắng'=>fn($m)=>$m['ga']>0&&!$m['gh'],'Hòa 0 – 0'=>fn($m)=>!$m['gh']&&!$m['ga']] as $name=>$fn):$list=array_filter($past,$fn); ?>
<section class="kzsa-boxlet"><h3><?php echo esc_html($name).' · '.count($list); ?></h3><?php $board($list,4); ?></section><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo kzsa_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzsa-block" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzsa-block-titlebar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzsa_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzsa-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzsa_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzsa_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzsa_filters($count); ?>
                <div class="kzsa-block-core kzsa-groupset"><?php echo kzsa_match_groups(kzsa_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo kzsa_intro('home'); ?>
</div><?php get_footer();