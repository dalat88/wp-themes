<?php
defined('ABSPATH') || exit;
$ctx = bzke_ctx();
$feed = $ctx['data'];
$today = bzke_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzke_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzke_match_feed('fixtures/'.bzke_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzke_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzke_score($m);$label=$score?implode(' – ',$score):bzke_time($m['ts']);
    $team=fn($t)=>bzke_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzke-both" href="'.esc_url(bzke_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzke_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzke_date_label($today);
?>
<div class="bzke-container bzke-desk bzke-kenh">
<header class="bzke-intro"><div><small>Bóng Đá Kênh · <?php echo esc_html($scope); ?></small><h2>Lịch trên sóng</h2></div><a href="<?php echo esc_url(bzke_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $live=bzke_streams_live();$air=is_wp_error($live)?[]:array_filter($live,fn($e)=>$e['sport']==='football'&&array_filter(array_column($e['streams'],'url'))); ?>
<section class="bzke-cabinet"><h3>Bóng đá đang phát</h3><div class="bzke-bricks"><?php foreach(array_slice($air,0,3) as $e)echo bzke_stream_card($e);if(!$air)echo bzke_empty('Chưa có luồng phát.'); ?></div></section>
<?php $next=bzke_streams_schedule();if(!is_wp_error($next)): ?><section class="bzke-cabinet"><h3>Sắp lên sóng</h3><ul><?php foreach(array_slice(array_filter($next,fn($e)=>$e['sport']==='football'),0,5) as $e){$day=bzke_time($e['ts'],'Ymd');if($day!==($shown??$today))echo '<li class="bzke-newday">'.esc_html(bzke_date_label($day)).'</li>';$shown=$day;echo bzke_guide_row($e);} ?></ul></section><?php endif; ?>
<?php if(is_wp_error($feed)):echo bzke_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzke-section" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzke-section-heading">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzke_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzke-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzke_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzke_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzke_filters($count); ?>
                <div class="bzke-section-bulk bzke-groupset"><?php echo bzke_match_groups(bzke_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo bzke_intro('home'); get_footer();