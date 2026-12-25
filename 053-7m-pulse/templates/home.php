<?php defined('ABSPATH') || exit;

function svpu_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svpu_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svpu_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svpu_league_name($league)); ?></b><time><?php echo esc_html(svpu_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svpu_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svpu_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svpu_part('match-toolbar',['count'=>svpu_count_states($games)]);
    svpu_part('match-list',['groups'=>svpu_group_by_league($games,$leagues),'scores_day'=>svpu_day()]);
    echo '</section>';
}
function svpu_view_home(): void {
    $ctx=svpu_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svpu_match_feed(svpu_feed_fixtures(svpu_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVPU_SITE['brand'].'  /  '.svpu_dm(svpu_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVPU_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svpu_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<div class="m7-centerpiece" data-scores="<?php echo esc_attr(svpu_day()); ?>">
<?php if ($spot) :
                    $m = $spot['match'];
                    $league = $spot['league']; ?>
                    <a class="m7-spot m7-is-<?php echo esc_attr($m['state']); ?>" href="<?php echo esc_url(svpu_url_match($m)); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
                        <span class="m7-spot-glow" aria-hidden="true"></span>
                        <span class="m7-spot-top">
                            <span class="m7-spot-league"><?php echo svpu_league_logo($league, 22); ?><?php echo esc_html(svpu_league_name($league)); ?><?php echo $m['round'] ? ' · ' . esc_html(svpu_round_label($m['round'])) : ''; ?></span>
                            <span class="m7-spot-tag"><?php echo $m['state'] === 'live' ? '<span class="m7-dot"></span> Trực tiếp' : 'Tâm điểm'; ?></span>
                        </span>
                        <span class="m7-spot-main">
                            <span class="m7-spot-team"><?php echo svpu_team_logo($m['home'], 96); ?><b><?php echo esc_html($m['home']['name']); ?></b></span>
                            <span class="m7-spot-center">
                                <?php if ($m['has_score']) : ?>
                                    <span class="m7-spot-score"><b data-gh><?php echo (int) $m['gh']; ?></b><i>:</i><b data-ga><?php echo (int) $m['ga']; ?></b></span>
                                    <span class="m7-spot-status" data-label><?php echo esc_html($m['label']); ?></span>
                                <?php else : ?>
                                    <span class="m7-spot-kick"><?php echo esc_html(svpu_time($m['ts'])); ?></span>
                                    <span class="m7-spot-status"><?php echo esc_html(svpu_day_label(svpu_time($m['ts'], 'Y-m-d')) . ' · ' . svpu_time($m['ts'], 'd/m')); ?></span>
                                    <span class="m7-countdown" data-countdown="<?php echo (int) $m['ts']; ?>"></span>
                                <?php endif; ?>
                            </span>
                            <span class="m7-spot-team"><?php echo svpu_team_logo($m['away'], 96); ?><b><?php echo esc_html($m['away']['name']); ?></b></span>
                        </span>
                        <span class="m7-spot-foot">
                            <?php if ($m['venue']) : ?><span><?php echo svpu_icon('pin'); ?><?php echo esc_html($m['venue']); ?></span><?php endif; ?>
                            <span class="m7-spot-cta">Trung tâm trận đấu <?php echo svpu_icon('chev'); ?></span>
                        </span>
                    </a><?php else: svpu_empty("Chưa có trận tâm điểm.");endif; ?>
<aside><h2>Đang thi đấu</h2><?php svpu_tiles(array_filter($live,fn($m)=>$m['id']!==($spot['match']['id']??null)),$leagues,2); ?></aside>
</div>
<?php svpu_board_list($today,$leagues,'Trận đấu hôm nay',true); ?>

</div></main>
<?php
get_footer();
}
svpu_view();
