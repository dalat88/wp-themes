<?php
defined('ABSPATH') || exit;
$rows=utlv_mk_next(48);
$sources=utlv_mk_sources($rows);
get_header();
?>
<div class="utlv-container utlv-desk">
<header class="utlv-cap"><div><small>Nhà Cái Uy Tín Live &nbsp; / &nbsp; <?php echo esc_html(utlv_date_label(utlv_today('Ymd'))); ?></small><h2>Tỷ lệ trong trận</h2></div><a href="<?php echo esc_url(utlv_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utlv-memo"><b>18+</b> Giá trực tiếp và lịch 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<section class="utlv-unit"><header class="utlv-unit-header"><h2>Đang thi đấu <small data-count-live><?php echo count(utlv_mk_inplay()); ?></small></h2><a href="<?php echo esc_url(utlv_url('inplay')); ?>">Toàn bộ →</a></header><div data-inplay="9"><?php echo utlv_mk_inplay_html(9); ?></div></section>
<section><h3>Tiếp theo</h3><div class="utlv-sheet"><?php $soon=$rows;usort($soon,fn($a,$b)=>$a['ts']<=>$b['ts']);utlv_tiles($soon,'mw',3); ?></div></section>
<?php echo $rows?utlv_card('Bảng tỷ lệ trong 48 giờ tới',utlv_mk_table(array_slice($rows,0,12),utlv_price_head(),'utlv_price_row'),utlv_url('odds')):utlv_empty('Chưa có tỷ lệ trước trận.'); ?>
</div>
<?php echo utlv_intro('home'); get_footer();
