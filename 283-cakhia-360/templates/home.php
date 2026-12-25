<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$live = ckts_live_matches();
$todayList = ckts_matches_on($today);
$done = array_values(array_filter($todayList,'ckts_is_done'));
usort($done,fn($a,$b)=>$b['ts']<=>$a['ts']);
$tops = array_values(array_filter(array_map('ckts_league',array_slice(ckts_top_league_ids(),0,5))));
get_header();
?>
<div class="ckts-wrap ckts-boardhome">
<div class="ckts-nameplate">
<div><small><?php echo esc_html(ckts_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckts_date_label($today,true)); ?></small>
<h1>Toàn cảnh bóng đá</h1></div>
<button type="button" data-open-search class="ckts-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php $next=array_filter($todayList,fn($m)=>$m['code']==='NS');usort($next,fn($a,$b)=>$a['ts']<=>$b['ts']); ?>
<div class="ckts-triple"><?php foreach([['Đang đá',$live,'truc-tiep'],['Sắp đá',$next,'lich-thi-dau'],['Đã kết thúc',$done,'ket-qua-bong-da']] as [$name,$games,$url]) : ?>
<section><h2><?php echo esc_html($name); ?><small><?php echo count($games); ?></small></h2><?php ckts_tileset($games,5); ?><a class="ckts-allgames" href="<?php echo esc_url(home_url($url.'/')); ?>">Xem tất cả →</a></section>
<?php endforeach; ?></div>
<?php ckts_competitions($tops); ?>

</div>
<?php get_footer();
