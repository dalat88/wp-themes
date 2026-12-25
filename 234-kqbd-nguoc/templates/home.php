<?php
defined('ABSPATH') || exit;
$ctx = kzng_ctx();
$feed = $ctx['data'];
$today = kzng_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzng_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzng_match_feed('fixtures/'.kzng_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzng_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzng_score($m);$label=$score?implode(' – ',$score):kzng_time($m['ts']);
    $team=fn($t)=>kzng_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzng-couple" href="'.esc_url(kzng_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzng_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzng_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzng_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzng_today('d/m',-1).' và '.kzng_today('d/m');
if(!$past)echo kzng_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzng-casing kzng-desk kzng-nguoc">
<header class="kzng-starter"><div><small>KQBD Ngược · <?php echo esc_html($scope); ?></small><h2>Đổi chiều sau giờ nghỉ</h2></div><a href="<?php echo esc_url(kzng_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $flips=array_filter($past,fn($m)=>isset($m['hth'],$m['hta'])&&($m['hth']-$m['hta'])*($m['gh']-$m['ga'])<0); ?>
<div class="kzng-split"><aside class="kzng-big"><b><?php echo count($flips); ?></b>trận lội ngược dòng</aside><section><?php foreach(array_slice($flips,0,6) as $m)$line($m,'Giờ nghỉ '.$m['hth'].' – '.$m['hta'].' → Chung cuộc · '.$tag($m));if(!$flips)echo kzng_empty('Chưa ghi nhận trận đảo chiều.'); ?></section></div>
<?php if(is_wp_error($feed)):echo kzng_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzng-sheet" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzng-sheet-topline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzng_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzng-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzng_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzng_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzng_filters($count); ?>
                <div class="kzng-sheet-bulk kzng-bunches"><?php echo kzng_match_groups(kzng_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo kzng_intro('home'); get_footer();