<?php
defined('ABSPATH') || exit;
$rows=skmw_mk_next(48);

get_header();
?>
<div class="skmw-shellbox skmw-desk">
<header class="skmw-cap"><div><small>Soi Kèo 1X2 &nbsp; / &nbsp; <?php echo esc_html(skmw_date_label(skmw_today('Ymd'))); ?></small><h2>Chủ nhà · Hòa · Đội khách</h2></div><a href="<?php echo esc_url(skmw_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skmw-memo"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<section><h3>Tỷ lệ và xác suất quy đổi từ giá 1X2</h3><div class="skmw-sheet"><?php skmw_tiles($rows,'mw',12,true); ?></div></section>
<section class="skmw-frame skmw-scoreboard"><header class="skmw-frame-toprow"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skmw_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skmw_price_table(array_slice($rows,0,12)):skmw_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skmw_intro('home'); ?>
</div>
<?php get_footer();
