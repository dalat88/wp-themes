<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$todayList = ckdd_matches_on($today);
$tops = array_values(array_filter(array_map('ckdd_league',array_slice(ckdd_top_league_ids(),0,5))));
$spot = ckdd_featured(20,72);
get_header();
?>
<div class="ckdd-wrap ckdd-boardhome">
<div class="ckdd-nameplate">
<div><small><?php echo esc_html(ckdd_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckdd_date_label($today,true)); ?></small>
<h1>So sánh hai đội</h1></div>
<button type="button" data-open-search class="ckdd-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php
$duels=array_values(array_filter($spot,fn($m)=>in_array($m['league']['id'],array_column($tops,'id'))));
if(!$duels)$duels=$spot?:$todayList;
?>
<section data-tabs class="ckdd-duels">
<?php if(!$duels)echo ckdd_groups_html([]);
foreach(array_slice($duels,0,4) as $i=>$m) : $data=ckdd_match_table_data($m); ?>
<div data-pane="game<?php echo $i; ?>" <?php if($i) echo 'hidden'; ?>>
<?php ckdd_headline_game($m); ?>
<section class="ckdd-padbox"><h2>So sánh trong giải</h2>
<?php if($data['h']&&$data['a']) : foreach(['rk'=>'Thứ hạng','pl'=>'Đã đá','w'=>'Trận thắng','gf'=>'Bàn thắng','ga'=>'Bàn thua','pts'=>'Điểm'] as $k=>$name) : ?>
<div class="ckdd-versus"><b><?php echo (int)$data['h'][$k]; ?></b><span><?php echo esc_html($name); ?></span><b><?php echo (int)$data['a'][$k]; ?></b></div>
<?php endforeach;else: ?><p class="ckdd-quiet">Chưa đủ dữ liệu xếp hạng cho hai đội.</p><?php endif; ?></section>
</div><?php endforeach; ?>
<nav class="ckdd-selectduel"><?php foreach(array_slice($duels,0,4) as $i=>$m) : ?><button class="<?php echo $i?'':'ckdd-on'; ?>" data-tab="game<?php echo $i; ?>"><?php echo esc_html($m['home']['name'].' – '.$m['away']['name']); ?></button><?php endforeach; ?></nav>
</section>
<?php ckdd_fixture_list($todayList,'Trận đấu trong ngày'); ?>

</div>
<?php get_footer();
