<?php
defined('ABSPATH') || exit;
$ctx = bzvi_ctx();
$feed = $ctx['data'];
$today = bzvi_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzvi_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzvi_match_feed('fixtures/'.bzvi_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzvi_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzvi_score($m);$label=$score?implode(' – ',$score):bzvi_time($m['ts']);
    $team=fn($t)=>bzvi_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzvi-twin" href="'.esc_url(bzvi_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzvi_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzvi_date_label($today);
?>
<div class="bzvi-outer bzvi-desk bzvi-vip">
<header class="bzvi-opening"><div><small>Bóng Đá VIP · <?php echo esc_html($scope); ?></small><h2>Trận được đánh dấu nổi bật</h2></div><a href="<?php echo esc_url(bzvi_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $hot=array_filter($games,fn($m)=>$m['hot']); ?>
<div class="bzvi-belt"><?php $board($hot,12); ?></div>
<?php if(is_wp_error($feed)):echo bzvi_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzvi-tray" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzvi-tray-frontline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzvi_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzvi-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzvi_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzvi_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzvi_filters($count); ?>
                <div class="bzvi-tray-inner bzvi-batches"><?php echo bzvi_match_groups(bzvi_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo bzvi_intro('home'); get_footer();