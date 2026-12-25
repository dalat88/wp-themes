<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(kngd_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="kngd-outer kngd-desk">
<header class="kngd-cap"><div><small>Kèo Nhà Cái Giải Đấu &nbsp; / &nbsp; <?php echo esc_html(kngd_date_label(kngd_today())); ?></small><h1 data-page-h1>Tỷ lệ theo giải đấu</h1></div><a href="<?php echo esc_url(kngd_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<?php $groups=[];foreach($pool as $m)$groups[$m['league_rec']['id']][]=$m;usort($groups,fn($a,$b)=>count($b)<=>count($a)); ?>
<nav class="kngd-map"><?php foreach(array_slice($groups,0,10) as $rows):$lg=$rows[0]['league_rec']; ?>
<a href="<?php echo esc_url(kngd_league_url($lg)); ?>"><?php echo kngd_img('leagues',$lg['id'],$lg['name'],36); ?><b><?php echo esc_html($lg['name']); ?></b><small><?php echo count($rows); ?> trận ↗</small></a>
<?php endforeach; ?></nav>
<?php echo kngd_league_odds()?:kngd_keo_board(); ?>

</div>
<?php echo kngd_intro('home'); get_footer();
