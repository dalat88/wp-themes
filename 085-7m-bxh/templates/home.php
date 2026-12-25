<?php defined('ABSPATH') || exit;

function svbx_tiles(array $games,array $leagues,int $limit=6): void {
    if(!$games){svbx_empty('Chưa có trận ở mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $league=$leagues[$m['lg']]??['id'=>$m['lg'],'name'=>''];
        ?>
        <a class="m7-ticket" href="<?php echo esc_url(svbx_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
            <span class="m7-torn"><b><?php echo esc_html(svbx_league_name($league)); ?></b><time><?php echo esc_html(svbx_time($m['ts'],'d/m · H:i')); ?></time></span>
            <?php foreach(['home'=>'gh','away'=>'ga'] as $team=>$score): ?>
            <span class="m7-rival"><?php echo svbx_team_logo($m[$team],28); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong><b <?php echo $team==='home'?'data-gh':'data-ga'; ?>><?php echo $m['has_score']?(int)$m[$score]:''; ?></b></span>
            <?php endforeach; ?>
            <span class="m7-statebar"><span data-label><?php echo esc_html($m['label']); ?></span> <span>Chi tiết ↗</span></span>
        </a>
    <?php endforeach;
}

function svbx_board_list(array $games,array $leagues,string $title,bool $filters=false): void {
    echo '<section class="m7-layout-main m7-daily"><h2 class="m7-heading">'.esc_html($title).'</h2>';
    if ($filters)svbx_part('match-toolbar',['count'=>svbx_count_states($games)]);
    svbx_part('match-list',['groups'=>svbx_group_by_league($games,$leagues),'scores_day'=>svbx_day()]);
    echo '</section>';
}
function svbx_view_home(): void {
    $ctx=svbx_ctx();
    $spot=$ctx['spotlight'];
    $live=$ctx['live']['matches'];
    $feed=svbx_match_feed(svbx_feed_fixtures(svbx_day()));
    $leagues=$ctx['leagues']+$feed['leagues'];
    $today=$feed['matches'];
    usort($today,fn($a,$b)=>$a['ts']<=>$b['ts']);
    $next=array_values(array_filter($today,fn($m)=>$m['state']==='upcoming'&&$m['ts']>time()));
    $done=array_reverse(array_values(array_filter($today,fn($m)=>$m['state']==='done'&&$m['has_score'])));
    get_header();
?>
<main class="m7-main" id="main"><div class="m7-wrap m7-board">
<div class="m7-cap"><div><small><?php echo esc_html(SVBX_SITE['brand'].'  /  '.svbx_dm(svbx_day(),'d/m/Y')); ?></small><h1><?php echo esc_html(SVBX_SITE['headline']); ?></h1></div><a href="<?php echo esc_url(svbx_url('fixtures')); ?>">Lịch thi đấu ↗</a></div>
<?php $tables=[];foreach([39,140,135,78,61] as $id){$data=svbx_feed_standings($id);if($data&&($table=svbx_standings_view($data)))$tables[$id]=$table;} ?>
<section data-tabs class="m7-rankwall">
<div role="tablist" class="m7-ranknav"><?php foreach($tables as $id=>$table):$l=$table['league']; ?>
<button type="button" role="tab" data-tab="rank<?php echo $id; ?>" aria-selected="<?php echo $id===array_key_first($tables)?'true':'false'; ?>"><?php echo svbx_league_logo($l,30).esc_html(svbx_league_name($l)); ?></button>
<?php endforeach; ?></div>
<?php if(!$tables)svbx_empty('Chưa có dữ liệu bảng điểm.');foreach($tables as $id=>$table): ?>
<div class="m7-rankbody" data-panel="rank<?php echo $id; ?>" <?php if($id!==array_key_first($tables))echo 'hidden'; ?>>
<h2 class="m7-heading"><?php echo esc_html(svbx_league_name($table['league']).' · '.$table['season']); ?></h2>
<?php svbx_part('standings-table',['groups'=>$table['groups']]); ?></div>
<?php endforeach; ?></section>
<section class="m7-section" data-tabs>
                <header class="m7-section-head">
                    <h2 class="m7-heading">Trận cầu tâm điểm</h2>
                    <div class="m7-pills" role="tablist">
                        <?php $i = 0;
                        foreach ($ctx['hot_days'] as $day => $groups) : ?>
                            <button type="button" role="tab" class="m7-pill" data-tab="d<?php echo esc_attr($day); ?>" aria-selected="<?php echo $i++ ? 'false' : 'true'; ?>">
                                <?php echo esc_html(svbx_day_label($day)); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </header>
                <?php $i = 0;
                foreach ($ctx['hot_days'] as $day => $groups) : ?>
                    <div data-panel="d<?php echo esc_attr($day); ?>"<?php echo $i++ ? ' hidden' : ''; ?>>
                        <?php svbx_part('match-list', [
                            'groups' => $groups,
                            'empty' => 'Không có trận tâm điểm trong ngày.',
                            'scores_day' => $day === svbx_day() ? $day : '',
                        ]); ?>
                        <a class="m7-more" href="<?php echo esc_url(svbx_url('fixtures', $day === svbx_day() ? '' : $day)); ?>">Toàn bộ lịch thi đấu <?php echo esc_html(mb_strtolower(svbx_day_label($day))); ?> <?php echo svbx_icon('chev'); ?></a>
                    </div>
                <?php endforeach; ?>
            </section>

</div></main>
<?php
get_footer();
}
svbx_view();
