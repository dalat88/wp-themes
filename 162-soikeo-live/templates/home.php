<?php
defined('ABSPATH') || exit;
$rows=sklv_mk_next(48);

get_header();
?>
<div class="sklv-outer sklv-desk">
<header class="sklv-cap"><div><small>Soi Kèo Live &nbsp; / &nbsp; <?php echo esc_html(sklv_date_label(sklv_today('Ymd'))); ?></small><h2>Đang trên sân</h2></div><a href="<?php echo esc_url(sklv_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="sklv-notation"><b>18+</b> Giá trực tiếp và lịch 48 giờ tới. Chỉ để tham khảo.</p>
<section class="sklv-block"><header class="sklv-block-crown"><h2>Đang thi đấu <small data-count-live><?php echo count(sklv_mk_inplay()); ?></small></h2><a href="<?php echo esc_url(sklv_url('inplay')); ?>">Toàn bộ →</a></header><div data-inplay="9"><?php echo sklv_mk_inplay_html(9); ?></div></section>
<section><h3>Tiếp theo</h3><div class="sklv-slips"><?php $soon=$rows;usort($soon,fn($a,$b)=>$a['ts']<=>$b['ts']);foreach(array_slice($soon,0,3) as $m)echo sklv_slip($m); ?></div></section>
<section class="sklv-block sklv-panelboard"><header class="sklv-block-crown"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(sklv_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?sklv_price_table(array_slice($rows,0,12)):sklv_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo sklv_intro('home'); ?>
</div>
<?php get_footer();
