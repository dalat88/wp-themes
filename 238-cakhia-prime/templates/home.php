<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$live = ckpr_live_matches();
$todayList = ckpr_matches_on($today);
$tops = array_values(array_filter(array_map('ckpr_league',array_slice(ckpr_top_league_ids(),0,5))));
$spot = ckpr_featured(20,72);
get_header();
?>
<div class="ckpr-wrap ckpr-boardhome">
<div class="ckpr-nameplate">
<div><small><?php echo esc_html(ckpr_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckpr_date_label($today,true)); ?></small>
<h1>Tâm điểm sân cỏ</h1></div>
<button type="button" data-open-search class="ckpr-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<div class="ckpr-stage">
<?php ckpr_headline_game($live[0]??$spot[0]??$todayList[0]??null); ?>
<aside class="ckpr-padbox"><h2><?php echo count($live)>1?'Cùng giờ trực tiếp':'Trận tiếp theo'; ?></h2><?php ckpr_tileset(count($live)>1?array_slice($live,1):array_filter($spot,fn($m)=>!ckpr_is_live($m)),3); ?></aside>
</div>
<?php ckpr_competitions($tops); ?>
<div class="ckpr-columns"><?php ckpr_fixture_list($todayList,'Trận hôm nay'); get_template_part('parts/side-standings',null,['leagues'=>$tops]); ?></div>

</div>
<?php get_footer();
