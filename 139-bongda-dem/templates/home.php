<?php
defined('ABSPATH') || exit;
$ctx = bzde_ctx();
$feed = $ctx['data'];
$today = bzde_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzde_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzde_match_feed('fixtures/'.bzde_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzde_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzde_score($m);$label=$score?implode(' – ',$score):bzde_time($m['ts']);
    $team=fn($t)=>bzde_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzde-double" href="'.esc_url(bzde_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzde_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzde_date_label($today);
?>
<div class="bzde-envelope bzde-desk bzde-dem">
<header class="bzde-opening"><div><small>Bóng Đá Đêm · <?php echo esc_html($scope); ?></small><h2>Từ tối nay đến sáng mai</h2></div><a href="<?php echo esc_url(bzde_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $evening=array_filter($games,fn($m)=>(int)bzde_time($m['ts'],'G')>=18);$night=array_filter($other(1),fn($m)=>(int)bzde_time($m['ts'],'G')<6);usort($night,fn($a,$b)=>$a['ts']<=>$b['ts']); ?>
<div class="bzde-split"><section class="bzde-case"><h3>Tối nay · Từ 18h</h3><?php $board($evening,8); ?></section><section class="bzde-case"><h3>Sáng mai · Trước 6h</h3><?php $board($night,8); ?></section></div>
<?php if(is_wp_error($feed)):echo bzde_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzde-compartment" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzde-compartment-frontline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzde_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzde-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzde_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzde_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzde_filters($count); ?>
                <div class="bzde-compartment-core bzde-bundles"><?php echo bzde_match_groups(bzde_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo bzde_intro('home'); ?>
</div><?php get_footer();