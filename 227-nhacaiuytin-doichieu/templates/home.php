<?php
defined('ABSPATH') || exit;
$rows=utdc_mk_next(48);
$sources=utdc_mk_sources($rows);
get_header();
?>
<div class="utdc-holder utdc-desk">
<header class="utdc-cap"><div><small>Nhà Cái Uy Tín Đối Chiếu &nbsp; / &nbsp; <?php echo esc_html(utdc_date_label(utdc_today('Ymd'))); ?></small><h2>Khoảng giá giữa các nguồn</h2></div><a href="<?php echo esc_url(utdc_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utdc-annotation"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<div class="utdc-rangegrid">
<?php $tracked=array_slice(array_filter($rows,fn($m)=>count(utdc_prices_by_source($m))>1),0,8);
if(!$tracked)echo utdc_empty('Chưa có trận đủ hai nguồn 1X2.');foreach($tracked as $m):$quotes=utdc_prices_by_source($m); ?>
<article><header><?php echo utdc_mk_teams($m,26); ?><span><?php echo count($quotes); ?> nguồn</span></header>
<?php foreach(['Chủ','Hòa','Khách'] as $j=>$label): $v=array_column($quotes,$j); ?>
<div><b><?php echo $label; ?></b><span><?php echo esc_html(min($v).' – '.max($v)); ?></span><strong>Δ <?php echo esc_html(number_format_i18n(max($v)-min($v),2)); ?></strong></div>
<?php endforeach; ?></article><?php endforeach; ?></div>
<?php echo $rows?utdc_card('Bảng tỷ lệ trong 48 giờ tới',utdc_mk_table(array_slice($rows,0,12),utdc_price_head(),'utdc_price_row'),utdc_url('odds')):utdc_empty('Chưa có tỷ lệ trước trận.'); ?>
</div>
<?php echo utdc_intro('home'); get_footer();
