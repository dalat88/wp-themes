<?php defined('ABSPATH') || exit;

function svli_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svli_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svli_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svli_league_name($league)); ?></b><time><?php echo esc_html(svli_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svli_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svli_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svli_part('match-toolbar',['count'=>svli_count_states($games)]);
    svli_part('match-list',['groups'=>svli_group_by_league($games,$leagues),'scores_day'=>svli_day()]);
    echo '</section>';
}
function svli_view_home(): void {
    $ctx=svli_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svli_match_feed(svli_feed_fixtures(svli_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVLI_SITE['brand'].'  /  '.svli_dm(svli_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVLI_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svli_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<nav class="m7-week" aria-label="Lịch bảy ngày">
<?php for($i=0;$i<7;$i++):$day=svli_day($i); ?>
<a href="<?php echo esc_url(svli_url('fixtures',$i?$day:'')); ?>"><span><?php echo esc_html(svli_day_label($day)); ?></span><b><?php echo esc_html(svli_dm($day,'d/m')); ?></b></a>
<?php endfor; ?></nav>
<?php $hours=[];foreach($next as $m)$hours[svli_time($m['ts'],'H:i')][]=$m;
if(!$hours)svli_empty('Hôm nay không còn trận sắp đá. Chọn ngày tiếp theo để xem lịch.');
foreach($hours as $hour=>$games): ?>
<section class="m7-hour"><h2><?php echo esc_html($hour); ?></h2><div><?php svli_tiles($games,$leagues,count($games)); ?></div></section>
<?php endforeach; ?>

</div></main>
<?php
get_footer();
}
svli_view();
