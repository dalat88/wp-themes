<?php
defined('ABSPATH') || exit;
function gocu_board(array $games,array $leagues,string $label='Bóng đá hôm nay'): void {
?>
<section class="gocu-block" data-live-date="<?php echo esc_attr(gocu_today('Ymd')); ?>" data-filterable>
<header class="gocu-block-heading"><h2><?php echo esc_html($label); ?></h2><a href="<?php echo esc_url(gocu_url('results')); ?>">Kết quả ↗</a></header>
<?php echo gocu_filters(gocu_count_states($games)); ?>
<div class="gocu-block-content gocu-clusters"><?php echo gocu_match_groups(gocu_group_by_league($games,$leagues),['view'=>'home','empty'=>'Chưa có trận đấu.']); ?></div>
</section>
<?php
}

function gocu_tickets(array $games,array $leagues,int $limit=6): void {
    if(!$games){echo gocu_empty('Chưa có trận trong mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $s=gocu_score($m);
        $tag=$m['detail']?'a':'div';
        ?>
        <<?php echo $tag; ?> class="gocu-ticket" <?php if($m['detail']): ?>href="<?php echo esc_url(gocu_match_url($m)); ?>"<?php endif; ?> data-mid="<?php echo (int)$m['id']; ?>" data-ts="<?php echo (int)$m['ts']; ?>" data-state="<?php echo esc_attr(gocu_state($m)); ?>">
        <span class="gocu-torn"><b><?php echo esc_html($leagues[$m['league']]['name']??''); ?></b><time><?php echo esc_html(gocu_time($m['ts'],'H:i')); ?></time></span>
        <span class="gocu-faceoff">
        <?php foreach(['home','away'] as $side):$t=$m[$side]; ?>
            <?php if($side==='away'): ?><span class="gocu-midpoint"><strong data-score><?php echo $s?'<b>'.(int)$s[0].'</b><i>–</i><b>'.(int)$s[1].'</b>':'VS'; ?></strong><small data-status><?php echo esc_html(gocu_status_label($m)); ?></small></span><?php endif; ?>
            <span class="gocu-squad"><?php echo gocu_img('teams',$t['logo'],$t['name'],44); ?><b><?php echo esc_html($t['name']); ?></b></span>
        <?php endforeach; ?></span>
        </<?php echo $tag; ?>>
    <?php endforeach;
}
function gocu_channels(): array {
    $rows=gocu_streams_live();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>array_filter(array_column($e['streams'],'url'))));
}
function gocu_coming(): array {
    $rows=gocu_streams_schedule();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>$e['ts']>time()));
}
function gocu_airlist(array $events,int $limit=8): void {
    if(!$events){echo gocu_empty('Chưa có lịch phát.');return;}
    foreach(array_slice($events,0,$limit) as $e): ?>
    <a class="gocu-airrow" href="<?php echo esc_url(gocu_stream_url($e)); ?>">
      <time><?php echo esc_html(gocu_time($e['ts'],'H:i')); ?><small><?php echo esc_html(gocu_time($e['ts'],'d/m')); ?></small></time>
      <span><small><?php echo esc_html($e['league']['name']); ?></small><b><?php echo esc_html($e['home']['name'].' – '.$e['away']['name']); ?></b></span>
      <em><?php echo esc_html($e['sport_label']); ?></em>
    </a>
    <?php endforeach;
}
