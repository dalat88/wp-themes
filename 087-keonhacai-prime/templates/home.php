<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knpr_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knpr-shellbox knpr-desk">
<header class="knpr-cap"><div><small>Kèo Nhà Cái Prime &nbsp; / &nbsp; <?php echo esc_html(knpr_date_label(knpr_today())); ?></small><h1 data-page-h1>Bảng kèo hôm nay</h1></div><a href="<?php echo esc_url(knpr_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<div class="knpr-foreword"><?php echo knpr_keo_spot()?:knpr_empty('Chưa có trận tâm điểm.'); ?><div class="knpr-intro"><h2>Giờ bóng lăn gần nhất</h2><?php knpr_tiles($pool,'mw',2); ?></div></div>
<?php echo knpr_keo_board(16).knpr_league_odds(); ?>

<?php echo knpr_intro('home'); ?>
</div>
<?php get_footer();
