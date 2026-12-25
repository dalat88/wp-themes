<?php
defined('ABSPATH') || exit;
$ctx = bznh_ctx();
$feed = $ctx['data'];
$today = bznh_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bznh_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bznh_match_feed('fixtures/'.bznh_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bznh_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bznh_score($m);$label=$score?implode(' – ',$score):bznh_time($m['ts']);
    $team=fn($t)=>bznh_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bznh-double" href="'.esc_url(bznh_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bznh_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bznh_date_label($today);
?>
<div class="bznh-casing bznh-desk bznh-nhip">
<header class="bznh-leadin"><div><small>Bóng Đá Nhịp · <?php echo esc_html($scope); ?></small><h2>Nhịp thi đấu trong ngày</h2></div><a href="<?php echo esc_url(bznh_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $hours=array_fill(0,24,[]);foreach($games as $m)$hours[(int)bznh_time($m['ts'],'G')][]=$m;$peak=max(1,max(array_map('count',$hours))); ?>
<div class="bznh-hours"><?php foreach($hours as $h=>$list): ?><a <?php if($list)echo 'href="#hour-'.$h.'"'; ?>><b><?php echo count($list); ?></b><i style="height:<?php echo 122*count($list)/$peak; ?>px"></i><?php echo $h; ?>h</a><?php endforeach; ?></div>
<div class="bznh-plates"><?php foreach($hours as $h=>$list)if($list): ?><details id="hour-<?php echo $h; ?>"><summary><?php echo $h; ?> giờ · <?php echo count($list); ?> trận</summary><?php $board($list, count($list)); ?></details><?php endif; ?></div>
<?php if(is_wp_error($feed)):echo bznh_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bznh-section" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bznh-section-topline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bznh_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bznh-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bznh_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bznh_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bznh_filters($count); ?>
                <div class="bznh-section-content bznh-groupset"><?php echo bznh_match_groups(bznh_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo bznh_intro('home'); ?></div><?php get_footer();