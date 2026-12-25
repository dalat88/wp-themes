<?php defined('ABSPATH') || exit;

function svat_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svat_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svat_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svat_league_name($league)); ?></b><time><?php echo esc_html(svat_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svat_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svat_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svat_part('match-toolbar',['count'=>svat_count_states($games)]);
    svat_part('match-list',['groups'=>svat_group_by_league($games,$leagues),'scores_day'=>svat_day()]);
    echo '</section>';
}
function svat_view_home(): void {
    $ctx=svat_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svat_match_feed(svat_feed_fixtures(svat_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVAT_SITE['brand'].'  /  '.svat_dm(svat_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVAT_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svat_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<?php $groups=svat_group_by_league($today,$leagues); ?>
<nav class="m7-globe" aria-label="Các giải trong ngày">
<?php foreach(array_slice($groups,0,12) as $g):$l=$g['league']; ?>
<a href="<?php echo esc_url(svat_url_league($l)); ?>"><?php echo svat_league_logo($l,42); ?><span><small><?php echo esc_html($l['country']??''); ?></small><b><?php echo esc_html(svat_league_name($l)); ?></b></span><em><?php echo count($g['matches']); ?> trận ↗</em></a>
<?php endforeach; ?></nav>
<?php svat_board_list($today,$leagues,'Lịch theo giải',true); ?>

</div></main>
<?php
get_footer();
}
svat_view();
