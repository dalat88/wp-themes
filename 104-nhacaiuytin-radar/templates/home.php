<?php
defined('ABSPATH') || exit;
$rows=utra_mk_next(48);
$sources=utra_mk_sources($rows);
get_header();
?>
<div class="utra-holder utra-desk">
<header class="utra-cap"><div><small>Nhà Cái Uy Tín Radar &nbsp; / &nbsp; <?php echo esc_html(utra_date_label(utra_today('Ymd'))); ?></small><h2>Biến động trước trận</h2></div><a href="<?php echo esc_url(utra_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utra-memo"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php $moves=utra_mk_moves($rows);$up=count(array_filter($moves,fn($item)=>$item[5]>0));utra_metrics(['Trận có thay đổi'=>count($moves),'Giá tăng ↑'=>$up,'Giá giảm ↓'=>count($moves)-$up]); ?>
<div class="utra-radar"><section><h3>Biến động lớn nhất mỗi trận</h3><?php echo utra_mk_moves_list(array_slice($moves,0,10)); ?></section><aside><h3>Giá 1X2 hiện tại</h3><?php utra_tiles(array_column($moves,0),'mw',3); ?></aside></div>
<?php echo $rows?utra_card('Bảng tỷ lệ trong 48 giờ tới',utra_mk_table(array_slice($rows,0,12),utra_price_head(),'utra_price_row'),utra_url('odds')):utra_empty('Chưa có tỷ lệ trước trận.'); ?>
<?php echo utra_intro('home'); ?>
</div>
<?php get_footer();
