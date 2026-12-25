<?php
defined('ABSPATH') || exit;
$rows=skra_mk_next(48);

get_header();
?>
<div class="skra-outer skra-desk">
<header class="skra-cap"><div><small>Soi Kèo Radar &nbsp; / &nbsp; <?php echo esc_html(skra_date_label(skra_today('Ymd'))); ?></small><h2>Giá tăng và giảm</h2></div><a href="<?php echo esc_url(skra_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skra-notation"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php $moves=skra_mk_moves($rows);$up=count(array_filter($moves,fn($item)=>$item[5]>0));skra_metrics(['Trận có thay đổi'=>count($moves),'Giá tăng ↑'=>$up,'Giá giảm ↓'=>count($moves)-$up]); ?>
<div class="skra-radar"><section><h3>Biến động lớn nhất mỗi trận</h3><?php echo skra_mk_moves_list(array_slice($moves,0,10)); ?></section><aside><h3>Giá 1X2 hiện tại</h3><?php skra_tiles(array_column($moves,0),'mw',3); ?></aside></div>
<section class="skra-tray skra-matchboard"><header class="skra-tray-upperbar"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skra_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skra_price_table(array_slice($rows,0,12)):skra_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skra_intro('home'); ?>
</div>
<?php get_footer();
