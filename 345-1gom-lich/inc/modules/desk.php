<?php
defined('ABSPATH') || exit;
function goli_board(array $games,array $leagues,string $label='Bóng đá hôm nay'): void {
?>
<section class="goli-block" data-live-date="<?php echo esc_attr(goli_today('Ymd')); ?>" data-filterable>
<header class="goli-block-capline"><h2><?php echo esc_html($label); ?></h2><a href="<?php echo esc_url(goli_url('results')); ?>">Kết quả ↗</a></header>
<?php echo goli_filters(goli_count_states($games)); ?>
<div class="goli-block-content goli-bundles"><?php echo goli_match_groups(goli_group_by_league($games,$leagues),['view'=>'home','empty'=>'Chưa có trận đấu.']); ?></div>
</section>
<?php
}

function goli_tickets(array $games,array $leagues,int $limit=6): void {
    if(!$games){echo goli_empty('Chưa có trận trong mục này.');return;}
    foreach(array_slice($games,0,$limit) as $m):
        $s=goli_score($m);
        $tag=$m['detail']?'a':'div';
        ?>
        <<?php echo $tag; ?> class="goli-ticket" <?php if($m['detail']): ?>href="<?php echo esc_url(goli_match_url($m)); ?>"<?php endif; ?> data-mid="<?php echo (int)$m['id']; ?>" data-ts="<?php echo (int)$m['ts']; ?>" data-state="<?php echo esc_attr(goli_state($m)); ?>">
        <span class="goli-torn"><b><?php echo esc_html($leagues[$m['league']]['name']??''); ?></b><time><?php echo esc_html(goli_time($m['ts'],'H:i')); ?></time></span>
        <span class="goli-faceoff">
        <?php foreach(['home','away'] as $side):$t=$m[$side]; ?>
            <?php if($side==='away'): ?><span class="goli-midpoint"><strong data-score><?php echo $s?'<b>'.(int)$s[0].'</b><i>–</i><b>'.(int)$s[1].'</b>':'VS'; ?></strong><small data-status><?php echo esc_html(goli_status_label($m)); ?></small></span><?php endif; ?>
            <span class="goli-squad"><?php echo goli_img('teams',$t['logo'],$t['name'],44); ?><b><?php echo esc_html($t['name']); ?></b></span>
        <?php endforeach; ?></span>
        </<?php echo $tag; ?>>
    <?php endforeach;
}
function goli_channels(): array {
    $rows=goli_streams_live();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>array_filter(array_column($e['streams'],'url'))));
}
function goli_coming(): array {
    $rows=goli_streams_schedule();
    return is_wp_error($rows)?[]:array_values(array_filter($rows,fn($e)=>$e['ts']>time()));
}
function goli_airlist(array $events,int $limit=8): void {
    if(!$events){echo goli_empty('Chưa có lịch phát.');return;}
    foreach(array_slice($events,0,$limit) as $e): ?>
    <a class="goli-airrow" href="<?php echo esc_url(goli_stream_url($e)); ?>">
      <time><?php echo esc_html(goli_time($e['ts'],'H:i')); ?><small><?php echo esc_html(goli_time($e['ts'],'d/m')); ?></small></time>
      <span><small><?php echo esc_html($e['league']['name']); ?></small><b><?php echo esc_html($e['home']['name'].' – '.$e['away']['name']); ?></b></span>
      <em><?php echo esc_html($e['sport_label']); ?></em>
    </a>
    <?php endforeach;
}
