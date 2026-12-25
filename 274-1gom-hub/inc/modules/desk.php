<?php
defined('ABSPATH') || exit;
function gohu_board(array $games,array $leagues,string $label='Bóng đá hôm nay'): void {
?>
<section class="gohu-unit" data-live-date="<?php echo esc_attr(gohu_today('Ymd')); ?>" data-filterable>
<header class="gohu-unit-header"><h2><?php echo esc_html($label); ?></h2><a href="<?php echo esc_url(gohu_url('results')); ?>">Kết quả ↗</a></header>
<?php echo gohu_filters(gohu_count_states($games)); ?>
<div class="gohu-unit-content gohu-clusters"><?php echo gohu_match_groups(gohu_group_by_league($games,$leagues),['view'=>'home','empty'=>'Chưa có trận đấu.']); ?></div>
</section>
<?php
}

function gohu_tickets(array $games,array $leagues,int $limit=6): void {
    if(!$games){echo gohu_empty('Chưa có trận trong mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $s=gohu_score($m);
        $tag=$m['detail']?'a':'div';
        ?>
        <<?php echo $tag; ?> class="gohu-ticket" <?php if($m['detail']): ?>href="<?php echo esc_url(gohu_match_url($m)); ?>"<?php endif; ?> data-mid="<?php echo (int)$m['id']; ?>" data-ts="<?php echo (int)$m['ts']; ?>" data-state="<?php echo esc_attr(gohu_state($m)); ?>">
        <span class="gohu-torn"><b><?php echo esc_html($leagues[$m['league']]['name']??''); ?></b><time><?php echo esc_html(gohu_time($m['ts'],'H:i')); ?></time></span>
        <span class="gohu-faceoff">
        <?php foreach(['home','away'] as $side):$t=$m[$side]; ?>
            <?php if($side==='away'): ?><span class="gohu-midpoint"><strong data-score><?php echo $s?'<b>'.(int)$s[0].'</b><i>–</i><b>'.(int)$s[1].'</b>':'VS'; ?></strong><small data-status><?php echo esc_html(gohu_status_label($m)); ?></small></span><?php endif; ?>
            <span class="gohu-squad"><?php echo gohu_img('teams',$t['logo'],$t['name'],44); ?><b><?php echo esc_html($t['name']); ?></b></span>
        <?php endforeach; ?></span>
        </<?php echo $tag; ?>>
    <?php endforeach;
}
function gohu_channels(): array {
    $rows=gohu_streams_live();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>array_filter(array_column($e['streams'],'url'))));
}
function gohu_coming(): array {
    $rows=gohu_streams_schedule();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>$e['ts']>time()));
}
function gohu_airlist(array $events,int $limit=8): void {
    if(!$events){echo gohu_empty('Chưa có lịch phát.');return;}
    foreach(array_slice($events,0,$limit) as $e): ?>
    <a class="gohu-airrow" href="<?php echo esc_url(gohu_stream_url($e)); ?>">
      <time><?php echo esc_html(gohu_time($e['ts'],'H:i')); ?><small><?php echo esc_html(gohu_time($e['ts'],'d/m')); ?></small></time>
      <span><small><?php echo esc_html($e['league']['name']); ?></small><b><?php echo esc_html($e['home']['name'].' – '.$e['away']['name']); ?></b></span>
      <em><?php echo esc_html($e['sport_label']); ?></em>
    </a>
    <?php endforeach;
}
