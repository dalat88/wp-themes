<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$live = ckar_live_matches();
$todayList = ckar_matches_on($today);
$tops = array_values(array_filter(array_map('ckar_league',array_slice(ckar_top_league_ids(),0,5))));
$spot = ckar_featured(60,72);
$rank = fn ($m) => array(preg_match('/\bU\d{2}\b/',$m['league']['name'].' '.$m['home']['name']),$m['date']);
usort($spot,fn ($a,$b) => $rank($a) <=> $rank($b));
get_header();
?>
<div class="ckar-wrap ckar-boardhome">
<div class="ckar-nameplate">
<div><small><?php echo esc_html(ckar_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckar_date_label($today,true)); ?></small>
<h1>Sân đấu trực tiếp</h1></div>
<button type="button" data-open-search class="ckar-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<section class="ckar-arenagrid">
<aside class="ckar-padbox"><h2>Chọn giải</h2><?php ckar_competitions($tops); ?></aside>
<div><h2><?php echo $live?'Đang thi đấu':'Sắp diễn ra'; ?></h2>
<div class="ckar-arenalist"><?php if (!$live&&!$spot) echo ckar_groups_html([]); ?><?php foreach(array_slice($live?:$spot,0,6) as $m)ckar_headline_game($m); ?></div>
<?php ckar_fixture_list($todayList,'Tất cả trận'); ?></div>
</section>

</div>
<?php get_footer();
