<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knbd_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knbd-envelope knbd-desk">
<header class="knbd-cap"><div><small>Kèo Nhà Cái Radar &nbsp; / &nbsp; <?php echo esc_html(knbd_date_label(knbd_today())); ?></small><h1 data-page-h1>Biến động giá 1X2</h1></div><a href="<?php echo esc_url(knbd_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<?php
$moves=[];
foreach(knbd_market_rows($pool,'mw') as $m){
    foreach(['Chủ','Hòa','Khách'] as $j=>$side){
        $old=$m['open']['mw'][$j]??null;
        $now=$m['odds']['mw'][$j];
        if(is_numeric($old)&&$old>0&&$old!=$now)$moves[]=[$m,$side,$old,$now,round(($now/$old-1)*100,2)];
    }
}
usort($moves,fn($a,$b)=>abs($b[4])<=>abs($a[4]));
$up=count(array_filter($moves,fn($row)=>$row[4]>0));
?>
<div class="knbd-totals"><?php foreach(['Giá thay đổi'=>count($moves),'Tăng ↑'=>$up,'Giảm ↓'=>count($moves)-$up] as $label=>$num): ?><div><?php echo esc_html($label); ?><strong><?php echo $num; ?></strong></div><?php endforeach; ?></div>
<section class="knbd-radar"><h2>Thay đổi lớn nhất so với lúc mở</h2>
<?php if(!$moves)echo knbd_empty('Chưa ghi nhận thay đổi.'); foreach(array_slice($moves,0,30) as [$m,$side,$old,$now,$pct]): ?>
<a href="<?php echo esc_url(knbd_match_url($m)); ?>"><span><?php echo knbd_side($m['home']).knbd_side($m['away']); ?></span><b><?php echo esc_html($side); ?></b><span><?php echo esc_html($old.' → '.$now); ?></span><strong class="<?php echo $pct>0?'gain':'loss'; ?>"><?php echo esc_html(sprintf('%+.2f%%',$pct)); ?></strong></a>
<?php endforeach; ?></section>

<?php echo knbd_intro('home'); ?>
</div>
<?php get_footer();
