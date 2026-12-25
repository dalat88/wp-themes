<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$todayList = ckgd_matches_on($today);
$tops = array_values(array_filter(array_map('ckgd_league',array_slice(ckgd_top_league_ids(),0,5))));
get_header();
?>
<div class="ckgd-wrap ckgd-boardhome">
<div class="ckgd-nameplate">
<div><small><?php echo esc_html(ckgd_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckgd_date_label($today,true)); ?></small>
<h1>Khám phá giải đấu</h1></div>
<button type="button" data-open-search class="ckgd-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php $groups=ckgd_group_by_league($todayList); ?>
<nav class="ckgd-mapgrid" aria-label="Các giải có trận hôm nay">
<?php if(!$groups) echo ckgd_groups_html([],'Chưa có lịch đấu.'); foreach(array_slice($groups,0,12) as $g) : $l=$g['league']; ?>
<a href="<?php echo esc_url(ckgd_url_league($l)); ?>"><?php echo ckgd_img($l['logo'],$l['name'],'ckgd-ll',44,'league'); ?><span><small><?php echo esc_html($l['country']??''); ?></small><b><?php echo esc_html($l['name']); ?></b></span><em><?php echo count($g['matches']); ?> trận ↗</em></a>
<?php endforeach; ?></nav>
<a class="ckgd-allgames" href="<?php echo esc_url(home_url('giai-dau/')); ?>">Danh mục giải đấu →</a>
<div class="ckgd-columns"><?php ckgd_fixture_list($todayList,'Lịch theo giải');get_template_part('parts/side-standings',null,['leagues'=>$tops]); ?></div>

</div>
<?php get_footer();
