<?php
defined('ABSPATH') || exit;
$rows=utng_mk_next(48);
$sources=utng_mk_sources($rows);
get_header();
?>
<div class="utng-outer utng-desk">
<header class="utng-cap"><div><small>Nhà Cái Uy Tín Nguồn &nbsp; / &nbsp; <?php echo esc_html(utng_date_label(utng_today('Ymd'))); ?></small><h2>Đối chiếu nguồn giá</h2></div><a href="<?php echo esc_url(utng_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utng-notation"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php $sample=array_slice(array_filter($rows,fn($m)=>count(utng_prices_by_source($m))>=2),0,3); ?>
<div class="utng-indexgrid">
<aside><h3>Nguồn 1X2</h3><?php if(!$sources)echo utng_empty('Chưa có nguồn giá.');foreach($sources as $book=>$v): ?>
<div><strong><?php echo esc_html($book); ?></strong><span><?php echo (int)$v['n']; ?> trận</span></div>
<?php endforeach; ?></aside>
<section><h3>Cùng trận, nhiều nguồn</h3><?php if(!$sample)echo utng_empty('Chưa có trận đủ hai nguồn.');foreach($sample as $m)echo utng_mk_compare_card($m); ?></section>
</div>
<?php echo $rows?utng_card('Bảng tỷ lệ trong 48 giờ tới',utng_mk_table(array_slice($rows,0,12),utng_price_head(),'utng_price_row'),utng_url('odds')):utng_empty('Chưa có tỷ lệ trước trận.'); ?>
<?php echo utng_intro('home'); ?></div>
<?php get_footer();
