<?php
defined('ABSPATH') || exit;
$ctx = kzna_ctx();
$feed = $ctx['data'];
$today = kzna_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzna_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzna_match_feed('fixtures/'.kzna_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzna_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzna_score($m);$label=$score?implode(' – ',$score):kzna_time($m['ts']);
    $team=fn($t)=>kzna_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzna-twin" href="'.esc_url(kzna_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzna_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzna_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzna_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzna_today('d/m',-1).' và '.kzna_today('d/m');
if(!$past)echo kzna_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzna-container kzna-desk kzna-nhanh">
<header class="kzna-opening"><div><small>KQBD Nhanh · <?php echo esc_html($scope); ?></small><h2>Kết quả mới nhất</h2></div><a href="<?php echo esc_url(kzna_url('results')); ?>">Xem kết quả ↗</a></header>
<div class="kzna-ticker"><?php foreach(array_slice($past,0,8) as $m): ?><section><time><?php echo esc_html(kzna_time($m['ts'],'d/m · H:i')); ?></time><?php $line($m,esc_html($leagues[$m['league']]['short']??'')); ?></section><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo kzna_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzna-shelf" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzna-shelf-upperbar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzna_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzna-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzna_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzna_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzna_filters($count); ?>
                <div class="kzna-shelf-core kzna-sets"><?php echo kzna_match_groups(kzna_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo kzna_intro('home'); ?>
</div><?php get_footer();