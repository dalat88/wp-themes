<?php
defined('ABSPATH') || exit;
$rows=utmw_mk_next(48);
$sources=utmw_mk_sources($rows);
get_header();
?>
<div class="utmw-shellbox utmw-desk">
<header class="utmw-cap"><div><small>Nhà Cái Uy Tín 1X2 &nbsp; / &nbsp; <?php echo esc_html(utmw_date_label(utmw_today('Ymd'))); ?></small><h2>Chủ nhà, hòa và khách</h2></div><a href="<?php echo esc_url(utmw_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utmw-memo"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<section><h3>Tỷ lệ và xác suất quy đổi từ giá 1X2</h3><div class="utmw-sheet"><?php utmw_tiles($rows,'mw',12,true); ?></div></section>
<?php echo $rows?utmw_card('Bảng tỷ lệ trong 48 giờ tới',utmw_mk_table(array_slice($rows,0,12),utmw_price_head(),'utmw_price_row'),utmw_url('odds')):utmw_empty('Chưa có tỷ lệ trước trận.'); ?>
<?php echo utmw_intro('home'); ?>
</div>
<?php get_footer();
