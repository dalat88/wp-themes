<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$todayList = ckst_matches_on($today);
$done = array_values(array_filter($todayList,'ckst_is_done'));
usort($done,fn($a,$b)=>$b['ts']<=>$a['ts']);
get_header();
?>
<div class="ckst-wrap ckst-boardhome">
<div class="ckst-nameplate">
<div><small><?php echo esc_html(ckst_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckst_date_label($today,true)); ?></small>
<h1>Nhịp độ ghi bàn</h1></div>
<button type="button" data-open-search class="ckst-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php
$goals=$draws=0;$hist=array_fill(0,6,0);
foreach($done as $m){$n=(int)$m['gh']+(int)$m['ga'];$goals+=$n;$draws+=(int)($m['gh']===$m['ga']);$hist[min(5,$n)]++;}
usort($done,fn($a,$b)=>($b['gh']+$b['ga'])<=>($a['gh']+$a['ga']));
?>
<div class="ckst-matrix">
<?php foreach(['Trận kết thúc'=>count($done),'Bàn thắng'=>$goals,'Bàn mỗi trận'=>$done?number_format_i18n($goals/count($done),2):'—','Tỷ lệ hòa'=>$done?round(100*$draws/count($done)).'%':'—'] as $k=>$v) : ?><div><?php echo esc_html($k); ?><b><?php echo esc_html((string)$v); ?></b></div><?php endforeach; ?>
</div>
<div class="ckst-stage">
<figure class="ckst-padbox"><h2>Số trận theo tổng bàn</h2><div class="ckst-bars"><?php foreach($hist as $n=>$v) : ?><div><b><?php echo $v; ?></b><i style="height:<?php echo (int)(135*$v/max(1,max($hist))); ?>px"></i><small><?php echo $n===5?'5+':$n; ?> bàn</small></div><?php endforeach; ?></div></figure>
<section class="ckst-padbox"><h2>Nhiều bàn nhất</h2><?php ckst_tileset($done,3); ?></section>
</div>
<?php ckst_fixture_list($done,'Trận đã kết thúc','ket-qua-bong-da/'); ?>

</div>
<?php get_footer();
