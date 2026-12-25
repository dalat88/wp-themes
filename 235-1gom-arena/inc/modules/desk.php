<?php
defined('ABSPATH') || exit;
function goar_board(array $games,array $leagues,string $label='Bóng đá hôm nay'): void {
?>
<section class="goar-shelf" data-live-date="<?php echo esc_attr(goar_today('Ymd')); ?>" data-filterable>
<header class="goar-shelf-capline"><h2><?php echo esc_html($label); ?></h2><a href="<?php echo esc_url(goar_url('results')); ?>">Kết quả ↗</a></header>
<?php echo goar_filters(goar_count_states($games)); ?>
<div class="goar-shelf-core goar-bundles"><?php echo goar_match_groups(goar_group_by_league($games,$leagues),['view'=>'home','empty'=>'Chưa có trận đấu.']); ?></div>
</section>
<?php
}

function goar_tickets(array $games,array $leagues,int $limit=6): void {
    if(!$games){echo goar_empty('Chưa có trận trong mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $s=goar_score($m);
        $tag=$m['detail']?'a':'div';
        ?>
        <<?php echo $tag; ?> class="goar-ticket" <?php if($m['detail']): ?>href="<?php echo esc_url(goar_match_url($m)); ?>"<?php endif; ?> data-mid="<?php echo (int)$m['id']; ?>" data-ts="<?php echo (int)$m['ts']; ?>" data-state="<?php echo esc_attr(goar_state($m)); ?>">
        <span class="goar-torn"><b><?php echo esc_html($leagues[$m['league']]['name']??''); ?></b><time><?php echo esc_html(goar_time($m['ts'],'H:i')); ?></time></span>
        <span class="goar-faceoff">
        <?php foreach(['home','away'] as $side):$t=$m[$side]; ?>
            <?php if($side==='away'): ?><span class="goar-midpoint"><strong data-score><?php echo $s?'<b>'.(int)$s[0].'</b><i>–</i><b>'.(int)$s[1].'</b>':'VS'; ?></strong><small data-status><?php echo esc_html(goar_status_label($m)); ?></small></span><?php endif; ?>
            <span class="goar-squad"><?php echo goar_img('teams',$t['logo'],$t['name'],44); ?><b><?php echo esc_html($t['name']); ?></b></span>
        <?php endforeach; ?></span>
        </<?php echo $tag; ?>>
    <?php endforeach;
}
function goar_channels(): array {
    $rows=goar_streams_live();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>array_filter(array_column($e['streams'],'url'))));
}
function goar_coming(): array {
    $rows=goar_streams_schedule();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>$e['ts']>time()));
}
function goar_airlist(array $events,int $limit=8): void {
    if(!$events){echo goar_empty('Chưa có lịch phát.');return;}
    foreach(array_slice($events,0,$limit) as $e): ?>
    <a class="goar-airrow" href="<?php echo esc_url(goar_stream_url($e)); ?>">
      <time><?php echo esc_html(goar_time($e['ts'],'H:i')); ?><small><?php echo esc_html(goar_time($e['ts'],'d/m')); ?></small></time>
      <span><small><?php echo esc_html($e['league']['name']); ?></small><b><?php echo esc_html($e['home']['name'].' – '.$e['away']['name']); ?></b></span>
      <em><?php echo esc_html($e['sport_label']); ?></em>
    </a>
    <?php endforeach;
}
