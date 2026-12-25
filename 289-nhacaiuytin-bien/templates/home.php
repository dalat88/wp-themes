<?php
defined('ABSPATH') || exit;
$rows=utbi_mk_next(48);
$sources=utbi_mk_sources($rows);
get_header();
?>
<div class="utbi-casing utbi-desk">
<header class="utbi-cap"><div><small>Nhà Cái Uy Tín Biên &nbsp; / &nbsp; <?php echo esc_html(utbi_date_label(utbi_today('Ymd'))); ?></small><h2>Biên giá 1X2</h2></div><a href="<?php echo esc_url(utbi_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utbi-annotation"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php $peak=max(array_merge([0.01],array_map(fn($s)=>abs($s['margin']),$sources))); ?>
<section class="utbi-barchart"><h3>Biên trung bình theo nguồn · 1X2</h3>
<?php if(!$sources)echo utbi_empty('Chưa có nguồn giá.');foreach($sources as $book=>$info): ?>
<div><b><?php echo esc_html($book); ?></b><span><?php echo (int)$info['n']; ?> trận</span><i style="--portion:<?php echo round(abs($info['margin'])*100/$peak,1); ?>%"></i><strong><?php echo esc_html(number_format_i18n($info['margin'],2)); ?>%</strong></div>
<?php endforeach; ?></section>
<div class="utbi-sheet"><?php utbi_tiles($rows,'mw',3); ?></div>
<?php echo $rows?utbi_card('Bảng tỷ lệ trong 48 giờ tới',utbi_mk_table(array_slice($rows,0,12),utbi_price_head(),'utbi_price_row'),utbi_url('odds')):utbi_empty('Chưa có tỷ lệ trước trận.'); ?>
</div>
<?php echo utbi_intro('home'); get_footer();
