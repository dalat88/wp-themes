<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$todayList = ckkq_matches_on($today);
$done = array_values(array_filter($todayList,'ckkq_is_done'));
usort($done,fn($a,$b)=>$b['ts']<=>$a['ts']);
get_header();
?>
<div class="ckkq-wrap ckkq-boardhome">
<div class="ckkq-nameplate">
<div><small><?php echo esc_html(ckkq_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckkq_date_label($today,true)); ?></small>
<h1>Tỷ số chung cuộc</h1></div>
<button type="button" data-open-search class="ckkq-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php
$yesterday=wp_date('Y-m-d',time()-DAY_IN_SECONDS);
$last=ckkq_matches_on($yesterday,'ckkq_is_done');
usort($last,fn($a,$b)=>$b['ts']<=>$a['ts']);
?>
<section data-tabs>
<div class="ckkq-segment"><button class="ckkq-on" data-tab="now">Hôm nay · <?php echo count($done); ?></button><button data-tab="last">Hôm qua · <?php echo count($last); ?></button></div>
<?php foreach(['now'=>$done,'last'=>$last] as $key=>$games) : ?>
<div data-pane="<?php echo esc_attr($key); ?>" <?php if($key==='last') echo 'hidden'; ?>>
<div class="ckkq-resultsheet"><?php ckkq_tileset($games,6,'Chưa có trận kết thúc.'); ?></div>
<?php ckkq_fixture_list(array_slice($games,0,80),count($games)>80?'80 kết quả gần nhất':'Kết quả theo giải','ket-qua-bong-da/#'.($key==='last'?$yesterday:$today)); ?>
</div><?php endforeach; ?></section>

</div>
<?php get_footer();
