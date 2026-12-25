<?php
defined('ABSPATH') || exit;
$ctx = kzhn_ctx();
$feed = $ctx['data'];
$today = kzhn_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kzhn_count_states($feed['matches']);
$games=is_wp_error($feed)?[]:$feed['matches'];
$leagues=is_wp_error($feed)?[]:$feed['leagues'];
usort($games,fn($a,$b)=>$a['ts']<=>$b['ts']);
$other=function($offset)use(&$leagues){
    $data=kzhn_match_feed('fixtures/'.kzhn_today('Ymd',$offset).'.json');
    if(is_wp_error($data))return [];
    $leagues+=$data['leagues'];
    return $data['matches'];
};
$tag=function($m)use(&$leagues){return esc_html(kzhn_time($m['ts'],'d/m · H:i').' · '.($leagues[$m['league']]['short']??''));};
$line=function($m,$caption='', $extra='') {
    $score=kzhn_score($m);$label=$score?implode(' – ',$score):kzhn_time($m['ts']);
    $team=fn($t)=>kzhn_img('teams',$t['logo'],$t['name'],28).'<span>'.esc_html($t['name']).'</span>';
    echo '<a class="kzhn-pair" href="'.esc_url(kzhn_match_url($m)).'">';
    if($caption!=='')echo '<small>'.$caption.'</small>';
    echo '<div><span>'.$team($m['home']).'</span><b>'.esc_html($label).'</b><span>'.$team($m['away']).'</span></div>'.$extra.'</a>';
};
$board=function($list,$limit=5)use($line,$tag){
    if(!$list)echo kzhn_empty('Chưa có trận phù hợp.');
    foreach(array_slice($list,0,$limit) as $m)$line($m,$tag($m));
};
$scope=kzhn_date_label($today);
$past=array_filter(array_merge($games,$other(-1)),fn($m)=>kzhn_state($m)==='done'&&isset($m['gh'],$m['ga']));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
$scope='Chung cuộc · '.kzhn_today('d/m',-1).' và '.kzhn_today('d/m');
if(!$past)echo kzhn_empty('Chưa có kết quả trong hai ngày này.');
?>
<div class="kzhn-envelope kzhn-desk kzhn-homnay">
<header class="kzhn-foreword"><div><small>KQBD Hôm Nay · <?php echo esc_html($scope); ?></small><h2>Tỷ số thường gặp</h2></div><a href="<?php echo esc_url(kzhn_url('results')); ?>">Xem kết quả ↗</a></header>
<?php $matrix=[];foreach($past as $m)$matrix[min(4,$m['gh'])][min(4,$m['ga'])][]=$m; ?>
<div class="kzhn-split"><section class="kzhn-crate"><h3>Bàn chủ ↓ · Bàn khách →</h3><div class="kzhn-matrix"><span></span>
<?php $labels=['0','1','2','3','4+'];foreach($labels as $l)echo '<b>'.$l.'</b>';foreach($labels as $i=>$l): ?><b><?php echo $l; ?></b><?php foreach($labels as $j=>$v):$n=count($matrix[$i][$j]??[]); ?>
<button type="button" data-cell="<?php echo "$i-$j"; ?>" aria-label="<?php echo "Chủ $l, khách $v, $n trận"; ?>" <?php disabled($n,0); ?>><?php echo $n; ?></button><?php endforeach;endforeach; ?></div></section>
<section class="kzhn-scrollbox" id="score-cells"><?php foreach($past as $m): ?><div data-pair="<?php echo min(4,$m['gh']).'-'.min(4,$m['ga']); ?>"><?php $line($m,$tag($m)); ?></div><?php endforeach; ?></section></div>
<script>
for(const b of document.querySelectorAll('[data-cell]'))b.onclick=()=>{
 const active=b.getAttribute('aria-pressed')!=='true';
 for(const el of document.querySelectorAll('[data-cell]'))el.setAttribute('aria-pressed',String(active&&el===b));
 for(const row of document.querySelectorAll('[data-pair]'))row.hidden=active&&row.dataset.pair!==b.dataset.cell;
 document.getElementById('score-cells').scrollTop=0;
};
</script>
<?php if(is_wp_error($feed)):echo kzhn_empty("Chưa có dữ liệu hôm nay.");else: ?>            <section class="kzhn-bay" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kzhn-bay-toprow">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kzhn_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kzhn-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kzhn_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kzhn_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kzhn_filters($count); ?>
                <div class="kzhn-bay-content kzhn-bundles"><?php echo kzhn_match_groups(kzhn_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
<?php endif; ?><?php echo kzhn_intro('home'); ?>
</div><?php get_footer();