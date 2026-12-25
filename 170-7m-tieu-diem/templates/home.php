<?php defined('ABSPATH') || exit;

function svtd_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svtd_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svtd_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svtd_league_name($league)); ?></b><time><?php echo esc_html(svtd_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svtd_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svtd_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svtd_part('match-toolbar',['count'=>svtd_count_states($games)]);
    svtd_part('match-list',['groups'=>svtd_group_by_league($games,$leagues),'scores_day'=>svtd_day()]);
    echo '</section>';
}
function svtd_view_home(): void {
    $ctx=svtd_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svtd_match_feed(svtd_feed_fixtures(svtd_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVTD_SITE['brand'].'  /  '.svtd_dm(svtd_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVTD_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svtd_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<div class="m7-showcase" data-scores="<?php echo esc_attr(svtd_day()); ?>"><?php svtd_tiles($ctx['next'],$leagues,3); ?></div>
<div class="m7-split"><section class="m7-section" data-tabs>
                <header class="m7-section-head">
                    <h2 class="m7-heading">Trận cầu tâm điểm</h2>
                    <div class="m7-pills" role="tablist">
                        <?php $i = 0;
                        foreach ($ctx['hot_days'] as $day => $groups) : ?>
                            <button type="button" role="tab" class="m7-pill" data-tab="d<?php echo esc_attr($day); ?>" aria-selected="<?php echo $i++ ? 'false' : 'true'; ?>">
                                <?php echo esc_html(svtd_day_label($day)); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </header>
                <?php $i = 0;
                foreach ($ctx['hot_days'] as $day => $groups) : ?>
                    <div data-panel="d<?php echo esc_attr($day); ?>"<?php echo $i++ ? ' hidden' : ''; ?>>
                        <?php svtd_part('match-list', [
                            'groups' => $groups,
                            'empty' => 'Không có trận tâm điểm trong ngày.',
                            'scores_day' => $day === svtd_day() ? $day : '',
                        ]); ?>
                        <a class="m7-more" href="<?php echo esc_url(svtd_url('fixtures', $day === svtd_day() ? '' : $day)); ?>">Toàn bộ lịch thi đấu <?php echo esc_html(mb_strtolower(svtd_day_label($day))); ?> <?php echo svtd_icon('chev'); ?></a>
                    </div>
                <?php endforeach; ?>
            </section>
<aside data-scores="<?php echo esc_attr(svtd_day()); ?>"><h2>Tiêu điểm</h2><?php if ($spot) :
                    $m = $spot['match'];
                    $league = $spot['league']; ?>
                    <a class="m7-spot m7-is-<?php echo esc_attr($m['state']); ?>" href="<?php echo esc_url(svtd_url_match($m)); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
                        <span class="m7-spot-glow" aria-hidden="true"></span>
                        <span class="m7-spot-top">
                            <span class="m7-spot-league"><?php echo svtd_league_logo($league, 22); ?><?php echo esc_html(svtd_league_name($league)); ?><?php echo $m['round'] ? ' · ' . esc_html(svtd_round_label($m['round'])) : ''; ?></span>
                            <span class="m7-spot-tag"><?php echo $m['state'] === 'live' ? '<span class="m7-dot"></span> Trực tiếp' : 'Tâm điểm'; ?></span>
                        </span>
                        <span class="m7-spot-main">
                            <span class="m7-spot-team"><?php echo svtd_team_logo($m['home'], 96); ?><b><?php echo esc_html($m['home']['name']); ?></b></span>
                            <span class="m7-spot-center">
                                <?php if ($m['has_score']) : ?>
                                    <span class="m7-spot-score"><b data-gh><?php echo (int) $m['gh']; ?></b><i>:</i><b data-ga><?php echo (int) $m['ga']; ?></b></span>
                                    <span class="m7-spot-status" data-label><?php echo esc_html($m['label']); ?></span>
                                <?php else : ?>
                                    <span class="m7-spot-kick"><?php echo esc_html(svtd_time($m['ts'])); ?></span>
                                    <span class="m7-spot-status"><?php echo esc_html(svtd_day_label(svtd_time($m['ts'], 'Y-m-d')) . ' · ' . svtd_time($m['ts'], 'd/m')); ?></span>
                                    <span class="m7-countdown" data-countdown="<?php echo (int) $m['ts']; ?>"></span>
                                <?php endif; ?>
                            </span>
                            <span class="m7-spot-team"><?php echo svtd_team_logo($m['away'], 96); ?><b><?php echo esc_html($m['away']['name']); ?></b></span>
                        </span>
                        <span class="m7-spot-foot">
                            <?php if ($m['venue']) : ?><span><?php echo svtd_icon('pin'); ?><?php echo esc_html($m['venue']); ?></span><?php endif; ?>
                            <span class="m7-spot-cta">Trung tâm trận đấu <?php echo svtd_icon('chev'); ?></span>
                        </span>
                    </a><?php else: svtd_empty("Chưa có trận tâm điểm.");endif; ?></aside></div>

</div></main>
<?php
get_footer();
}
svtd_view();
