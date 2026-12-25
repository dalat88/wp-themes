<?php defined('ABSPATH') || exit;

function svnt_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svnt_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svnt_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svnt_league_name($league)); ?></b><time><?php echo esc_html(svnt_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svnt_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svnt_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svnt_part('match-toolbar',['count'=>svnt_count_states($games)]);
    svnt_part('match-list',['groups'=>svnt_group_by_league($games,$leagues),'scores_day'=>svnt_day()]);
    echo '</section>';
}
function svnt_view_home(): void {
    $ctx=svnt_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svnt_match_feed(svnt_feed_fixtures(svnt_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVNT_SITE['brand'].'  /  '.svnt_dm(svnt_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVNT_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svnt_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<div class="m7-wall" data-scores="<?php echo esc_attr(svnt_day()); ?>"><?php svnt_tiles($live?:$next,$leagues,8); ?></div>
<?php svnt_board_list($today,$leagues,'Trung tâm trận đấu',true); ?>

</div></main>
<?php
get_footer();
}
svnt_view();
