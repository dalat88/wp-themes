<?php defined('ABSPATH') || exit;

function svpl_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svpl_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svpl_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svpl_league_name($league)); ?></b><time><?php echo esc_html(svpl_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svpl_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svpl_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svpl_part('match-toolbar',['count'=>svpl_count_states($games)]);
    svpl_part('match-list',['groups'=>svpl_group_by_league($games,$leagues),'scores_day'=>svpl_day()]);
    echo '</section>';
}
function svpl_view_home(): void {
    $ctx=svpl_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svpl_match_feed(svpl_feed_fixtures(svpl_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVPL_SITE['brand'].'  /  '.svpl_dm(svpl_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVPL_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svpl_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<section class="m7-cinema">
<?php $clips=array_filter($ctx['videos'],fn($v)=>!empty($v['id']??$v['video_id']??'')&&($v['embeddable']??true));if(!$clips)svpl_empty('Nguồn video chưa có nội dung.');foreach(array_slice($clips,0,5) as $v)svpl_part('video-card',['v'=>$v]); ?>
</section>
<a class="m7-more" href="<?php echo esc_url(svpl_url('video')); ?>">Thư viện video →</a>
<section class="m7-section" data-tabs>
                <header class="m7-section-head">
                    <h2 class="m7-heading">Trận cầu tâm điểm</h2>
                    <div class="m7-pills" role="tablist">
                        <?php $i = 0;
                        foreach ($ctx['hot_days'] as $day => $groups) : ?>
                            <button type="button" role="tab" class="m7-pill" data-tab="d<?php echo esc_attr($day); ?>" aria-selected="<?php echo $i++ ? 'false' : 'true'; ?>">
                                <?php echo esc_html(svpl_day_label($day)); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </header>
                <?php $i = 0;
                foreach ($ctx['hot_days'] as $day => $groups) : ?>
                    <div data-panel="d<?php echo esc_attr($day); ?>"<?php echo $i++ ? ' hidden' : ''; ?>>
                        <?php svpl_part('match-list', [
                            'groups' => $groups,
                            'empty' => 'Không có trận tâm điểm trong ngày.',
                            'scores_day' => $day === svpl_day() ? $day : '',
                        ]); ?>
                        <a class="m7-more" href="<?php echo esc_url(svpl_url('fixtures', $day === svpl_day() ? '' : $day)); ?>">Toàn bộ lịch thi đấu <?php echo esc_html(mb_strtolower(svpl_day_label($day))); ?> <?php echo svpl_icon('chev'); ?></a>
                    </div>
                <?php endforeach; ?>
            </section>

</div></main>
<?php
svpl_part('video-dialog');
get_footer();
}
svpl_view();
