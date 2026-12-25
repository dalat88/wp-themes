<?php defined('ABSPATH') || exit;

function svts_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svts_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svts_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svts_league_name($league)); ?></b><time><?php echo esc_html(svts_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svts_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svts_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svts_part('match-toolbar',['count'=>svts_count_states($games)]);
    svts_part('match-list',['groups'=>svts_group_by_league($games,$leagues),'scores_day'=>svts_day()]);
    echo '</section>';
}
function svts_view_home(): void {
    $ctx=svts_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svts_match_feed(svts_feed_fixtures(svts_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVTS_SITE['brand'].'  /  '.svts_dm(svts_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVTS_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svts_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<div class="m7-lanes" data-scores="<?php echo esc_attr(svts_day()); ?>">
<?php foreach([['Đang đá',$live,'streams'],['Sắp đá',$next,'fixtures'],['Kết thúc',$done,'results']] as [$label,$games,$route]): ?>
<section><h2><?php echo esc_html($label); ?><small><?php echo count($games); ?></small></h2><?php svts_tiles($games,$leagues,5); ?><a class="m7-more" href="<?php echo esc_url(svts_url($route)); ?>">Xem thêm →</a></section>
<?php endforeach; ?></div>
<section class="m7-section" data-tabs>
                <header class="m7-section-head">
                    <h2 class="m7-heading">Trận cầu tâm điểm</h2>
                    <div class="m7-pills" role="tablist">
                        <?php $i = 0;
                        foreach ($ctx['hot_days'] as $day => $groups) : ?>
                            <button type="button" role="tab" class="m7-pill" data-tab="d<?php echo esc_attr($day); ?>" aria-selected="<?php echo $i++ ? 'false' : 'true'; ?>">
                                <?php echo esc_html(svts_day_label($day)); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </header>
                <?php $i = 0;
                foreach ($ctx['hot_days'] as $day => $groups) : ?>
                    <div data-panel="d<?php echo esc_attr($day); ?>"<?php echo $i++ ? ' hidden' : ''; ?>>
                        <?php svts_part('match-list', [
                            'groups' => $groups,
                            'empty' => 'Không có trận tâm điểm trong ngày.',
                            'scores_day' => $day === svts_day() ? $day : '',
                        ]); ?>
                        <a class="m7-more" href="<?php echo esc_url(svts_url('fixtures', $day === svts_day() ? '' : $day)); ?>">Toàn bộ lịch thi đấu <?php echo esc_html(mb_strtolower(svts_day_label($day))); ?> <?php echo svts_icon('chev'); ?></a>
                    </div>
                <?php endforeach; ?>
            </section>

</div></main>
<?php
get_footer();
}
svts_view();
