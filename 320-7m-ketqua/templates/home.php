<?php defined('ABSPATH') || exit;

function svkq_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svkq_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svkq_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svkq_league_name($league)); ?></b><time><?php echo esc_html(svkq_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svkq_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svkq_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svkq_part('match-toolbar',['count'=>svkq_count_states($games)]);
    svkq_part('match-list',['groups'=>svkq_group_by_league($games,$leagues),'scores_day'=>svkq_day()]);
    echo '</section>';
}
function svkq_view_home(): void {
    $ctx=svkq_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svkq_match_feed(svkq_feed_fixtures(svkq_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVKQ_SITE['brand'].'  /  '.svkq_dm(svkq_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVKQ_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svkq_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<section><h2 class="m7-heading">Vừa kết thúc</h2><div class="m7-sheet"><?php svkq_tiles($done,$leagues,6); ?></div></section>
<?php svkq_board_list($done,$leagues,'Kết quả theo giải'); ?>

</div></main>
<?php
get_footer();
}
svkq_view();
