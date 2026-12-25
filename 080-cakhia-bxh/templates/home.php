<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$todayList = ckbx_matches_on($today);
$tops = array_values(array_filter(array_map('ckbx_league',array_slice(ckbx_top_league_ids(),0,5))));
get_header();
?>
<div class="ckbx-wrap ckbx-boardhome">
<div class="ckbx-nameplate">
<div><small><?php echo esc_html(ckbx_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckbx_date_label($today,true)); ?></small>
<h1>Cuộc đua thứ hạng</h1></div>
<button type="button" data-open-search class="ckbx-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<section class="ckbx-rankgrid" data-tabs>
<div class="ckbx-selectrank">
<?php foreach($tops as $i=>$l) : ?><button type="button" class="<?php echo $i?'':'ckbx-on'; ?>" data-tab="r<?php echo (int)$l['id']; ?>"><?php echo ckbx_img($l['logo'],$l['name'],'ckbx-ll',28,'league'); ?><?php echo esc_html($l['name']); ?></button><?php endforeach; ?>
</div>
<?php if(!$tops) echo ckbx_groups_html([],'Chưa có dữ liệu bảng xếp hạng.');
foreach($tops as $i=>$l) : $st=ckbx_standings($l['id']); ?>
<div data-pane="r<?php echo (int)$l['id']; ?>" <?php if($i) echo 'hidden'; ?>>
<section class="ckbx-padbox"><h2><?php echo esc_html($l['name']); ?> <small><?php echo esc_html($st['season']??''); ?></small></h2>
<?php echo ckbx_standings_table($st); ?><a class="ckbx-allgames" href="<?php echo esc_url(ckbx_url_standings($l)); ?>">Thống kê giải →</a></section>
</div><?php endforeach; ?></section>
<?php ckbx_fixture_list($todayList,'Sân cỏ hôm nay'); ?>

</div>
<?php get_footer();
