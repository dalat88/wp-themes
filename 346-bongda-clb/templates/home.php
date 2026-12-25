<?php
defined('ABSPATH') || exit;
$ctx = bzcl_ctx();
$feed = $ctx['data'];
$today = bzcl_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bzcl_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=bzcl_match_feed('fixtures/'.bzcl_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(bzcl_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=bzcl_score($m);$label=$score?implode(' – ',$score):bzcl_time($m['ts']);
    $team=fn($t)=>bzcl_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="bzcl-two" href="'.esc_url(bzcl_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo bzcl_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=bzcl_date_label($today);
?>
<div class="bzcl-casing bzcl-desk bzcl-clb">
<header class="bzcl-intro"><div><small>Bóng Đá CLB · <?php echo esc_html($scope); ?></small><h2>Tìm đội bóng</h2></div><a href="<?php echo esc_url(bzcl_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $clubs=[];foreach($games as $m)foreach(['home','away'] as $side)if($m[$side]['id'])$clubs[$m[$side]['name']]=$m;ksort($clubs); ?>
<label class="bzcl-findclub">Tên đội <input type="search" id="club-search" placeholder="Nhập tên đội bóng" autocomplete="off"></label>
<div class="bzcl-blocks bzcl-scrollbox" id="club-list"><?php foreach($clubs as $name=>$m): ?><section data-club="<?php echo esc_attr($name); ?>"><?php $line($m,esc_html($name)); ?></section><?php endforeach; ?></div>
<p id="no-club" hidden>Không tìm thấy đội phù hợp.</p>
<script>
document.getElementById('club-search').addEventListener('input',function(){
 const clean=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d').trim();
 let count=0;
 for(const el of document.querySelectorAll('[data-club]')){
 el.hidden=!clean(el.dataset.club).includes(clean(this.value));if(!el.hidden)count++;
 }
 document.getElementById('no-club').hidden=count>0;
});
</script>
<?php if(is_wp_error($feed)):echo bzcl_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="bzcl-shelf" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bzcl-shelf-caption">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bzcl_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bzcl-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bzcl_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bzcl_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bzcl_filters($count); ?>
                <div class="bzcl-shelf-middle bzcl-sets"><?php echo bzcl_match_groups(bzcl_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?></div><?php echo bzcl_intro('home'); get_footer();