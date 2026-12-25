<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goar-holder goar-desk">
<header class="goar-cap"><div><small>1GOM Arena &nbsp; / &nbsp; <?php echo esc_html(goar_date_label(goar_today('Ymd'))); ?></small><h2>Đấu trường esports</h2></div><a href="<?php echo esc_url(goar_url('fixtures')); ?>">Lịch bóng đá ↗</a></header>
<?php
$ev=goar_esports_events();
$games=[];
foreach(['live','next','done'] as $status)foreach($ev[$status] as $e)$games[$e['game']][]=$e;
?>
<div class="goar-arena">
<aside><h2>Trò chơi</h2><?php foreach(array_keys($games) as $i=>$game): ?><a href="#game-<?php echo $i; ?>"><?php echo esc_html($game); ?><b><?php echo count($games[$game]); ?></b></a><?php endforeach; ?><a href="<?php echo esc_url(goar_url('esports')); ?>">Tất cả esports ↗</a></aside>
<div><?php echo $ev['live'] || !$games ? goar_esports_panel(array_merge($ev,['next'=>[],'done'=>[]]),8) : ''; ?>
<?php foreach(array_keys($games) as $i=>$game): ?>
<?php $rest=array_filter($games[$game],fn($e)=>$e['bucket']!=='live'); ?>
<section id="game-<?php echo $i; ?>"><?php echo $rest ? goar_card($game,goar_esports_rows(array_slice($rest,0,8))) : ''; ?></section>
<?php endforeach; ?></div>
</div></div>
<?php echo goar_intro('home'); get_footer();
