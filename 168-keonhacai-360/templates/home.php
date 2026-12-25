<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knts_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knts-outer knts-desk">
<header class="knts-cap"><div><small>Kèo Nhà Cái 360 &nbsp; / &nbsp; <?php echo esc_html(knts_date_label(knts_today())); ?></small><h1 data-page-h1>Toàn cảnh thị trường</h1></div><a href="<?php echo esc_url(knts_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<div class="knts-lanes"><?php foreach(['ah'=>'Châu Á','ou'=>'Tài xỉu','mw'=>'1X2'] as $mk=>$label): ?>
<section><h2><?php echo esc_html($label); ?><small><?php echo count(knts_market_rows($pool,$mk)); ?> trận</small></h2><?php knts_tiles($pool,$mk,7); ?></section>
<?php endforeach; ?></div>
<?php echo knts_keo_board(); ?>

<?php echo knts_intro('home'); ?>
</div>
<?php get_footer();
