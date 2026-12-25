<?php
defined('ABSPATH') || exit;
$ctx = bzsa_ctx();
$feed = $ctx['data'];
$today = bzsa_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzsa_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzsa_match_feed('fixtures/'.bzsa_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzsa_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzsa_score($m);$label=$score?implode(' – ',$score):bzsa_time($m['ts']);
    $team=fn($t)=>bzsa_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzsa-two" href="'.esc_url(bzsa_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzsa_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzsa_date_label($today);
?>
<div class="bzsa-envelope bzsa-desk bzsa-san">
<header class="bzsa-opening"><div><small>Bóng Đá Sân · <?php echo esc_html($scope); ?></small><h2>Sân nào có trận?</h2></div><a href="<?php echo esc_url(bzsa_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $sites=[];foreach($games as $m)if($m['venue'])$sites[$m['venue'].' · '.$m['city']][]=$m; ?>
<div class="bzsa-plates"><?php foreach(array_slice($sites,0,6,true) as $place=>$list): ?>
<section class="bzsa-boxed"><h3><?php echo esc_html(preg_replace('/ · $/u','',$place)); ?></h3><?php $board($list); ?></section>
<?php endforeach;if(!$sites)echo bzsa_empty('Lịch hôm nay chưa có tên sân.'); ?></div>
<?php if(is_wp_error($feed)):echo bzsa_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzsa-block" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzsa-block-masthead">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzsa_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzsa-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzsa_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzsa_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzsa_filters($count); ?>
                <div class="bzsa-block-inner bzsa-groupset"><?php echo bzsa_match_groups(bzsa_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo bzsa_intro('home'); ?>
</div><?php get_footer();