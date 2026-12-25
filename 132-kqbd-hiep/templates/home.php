<?php
defined('ABSPATH') || exit;
$ctx = kzhi_ctx();
$feed = $ctx['data'];
$today = kzhi_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzhi_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzhi_match_feed('fixtures/'.kzhi_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzhi_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzhi_score($m);$label=$score?implode(' – ',$score):kzhi_time($m['ts']);
    $team=fn($t)=>kzhi_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzhi-both" href="'.esc_url(kzhi_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzhi_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzhi_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzhi_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzhi_today('d/m',-1).' và '.kzhi_today('d/m');
if(!$past)echo kzhi_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzhi-shellbox kzhi-desk kzhi-hiep">
<header class="kzhi-foreword"><div><small>KQBD Hiệp · <?php echo esc_html($scope); ?></small><h2>Từ giờ nghỉ đến hết trận</h2></div><a href="<?php echo esc_url(kzhi_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $half=array_filter($past,fn($m)=>isset($m['hth'],$m['hta'])); ?>
<div class="kzhi-slabs"><?php foreach(array_slice($half,0,9) as $m)$line($m,$tag($m),'<strong>Hết hiệp một &nbsp; '.$m['hth'].' – '.$m['hta'].'</strong>');if(!$half)echo kzhi_empty('Chưa có tỷ số hiệp một.'); ?></div>
<?php if(is_wp_error($feed)):echo kzhi_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzhi-pane" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzhi-pane-lintel">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzhi_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzhi-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzhi_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzhi_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzhi_filters($count); ?>
                <div class="kzhi-pane-core kzhi-batches"><?php echo kzhi_match_groups(kzhi_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo kzhi_intro('home'); ?>
</div><?php get_footer();