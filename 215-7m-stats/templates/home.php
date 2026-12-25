<?php defined('ABSPATH') || exit;

function svst_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svst_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svst_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svst_league_name($league)); ?></b><time><?php echo esc_html(svst_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svst_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svst_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svst_part('match-toolbar',['count'=>svst_count_states($games)]);
    svst_part('match-list',['groups'=>svst_group_by_league($games,$leagues),'scores_day'=>svst_day()]);
    echo '</section>';
}
function svst_view_home(): void {
    $ctx=svst_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svst_match_feed(svst_feed_fixtures(svst_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVST_SITE['brand'].'  /  '.svst_dm(svst_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVST_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svst_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<?php
$hist=array_fill(0,6,0);$sum=$draw=0;
foreach($done as $m){$total=(int)$m['gh']+(int)$m['ga'];$sum+=$total;$hist[min(5,$total)]++;$draw+=(int)($m['gh']==$m['ga']);}
usort($done,fn($a,$b)=>($b['gh']+$b['ga'])<=>($a['gh']+$a['ga']));
?>
<div class="m7-kpis"><?php foreach(['Đã kết thúc'=>count($done),'Bàn thắng'=>$sum,'Bàn mỗi trận'=>$done?number_format_i18n($sum/count($done),2):'—','Trận hòa'=>$draw] as $label=>$value): ?><div><?php echo esc_html($label); ?><b><?php echo esc_html($value); ?></b></div><?php endforeach; ?></div>
<div class="m7-analysis"><section><h2>Phân bố tổng bàn</h2>
<?php foreach($hist as $i=>$v): ?><div class="m7-barline"><span><?php echo $i===5?'5+':$i; ?> bàn</span><i style="--fill:<?php echo round($v*100/max(1,max($hist))); ?>%"></i><b><?php echo $v; ?> trận</b></div><?php endforeach; ?></section>
<aside><h2>Nhiều bàn nhất</h2><?php svst_tiles($done,$leagues,2); ?></aside></div>
<?php svst_board_list($done,$leagues,'Kết quả hôm nay'); ?>

</div></main>
<?php
get_footer();
}
svst_view();
