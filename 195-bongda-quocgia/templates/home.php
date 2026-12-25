<?php
defined('ABSPATH') || exit;
$ctx = bzqg_ctx();
$feed = $ctx['data'];
$today = bzqg_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzqg_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzqg_match_feed('fixtures/'.bzqg_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzqg_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzqg_score($m);$label=$score?implode(' – ',$score):bzqg_time($m['ts']);
    $team=fn($t)=>bzqg_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzqg-both" href="'.esc_url(bzqg_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzqg_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzqg_date_label($today);
?>
<div class="bzqg-casing bzqg-desk bzqg-quocgia">
<header class="bzqg-starter"><div><small>Bóng Đá Quốc Gia · <?php echo esc_html($scope); ?></small><h2>Bản đồ giải đấu</h2></div><a href="<?php echo esc_url(bzqg_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $countries=[];foreach($games as $m)if(isset($leagues[$m['league']])){$l=$leagues[$m['league']];$countries[$l['country_vi']?:'Quốc tế'][$l['id']]=$l;}ksort($countries); ?>
<div class="bzqg-plates bzqg-scrollbox"><?php foreach($countries as $country=>$ls): ?><section class="bzqg-boxlet"><h3><?php echo esc_html($country); ?></h3><?php foreach($ls as $l): ?><a class="bzqg-local" href="<?php echo esc_url(bzqg_league_url($l)); ?>"><?php echo bzqg_img('leagues',$l['logo'],$l['name'],30),esc_html($l['short']); ?></a><?php endforeach; ?></section><?php endforeach; ?></div>
<?php if(is_wp_error($feed)):echo bzqg_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzqg-section" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzqg-section-topline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzqg_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzqg-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzqg_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzqg_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzqg_filters($count); ?>
                <div class="bzqg-section-bulk bzqg-groupset"><?php echo bzqg_match_groups(bzqg_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo bzqg_intro('home'); ?>
</div><?php get_footer();