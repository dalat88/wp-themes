<?php
defined('ABSPATH') || exit;
$rows=utts_mk_next(48);
$sources=utts_mk_sources($rows);
get_header();
?>
<div class="utts-envelope utts-desk">
<header class="utts-cap"><div><small>Nhà Cái Uy Tín 360 &nbsp; / &nbsp; <?php echo esc_html(utts_date_label(utts_today('Ymd'))); ?></small><h2>Toàn cảnh thị trường</h2></div><a href="<?php echo esc_url(utts_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utts-notation"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php utts_metrics(['Trận có tỷ lệ'=>count($rows),'Nguồn 1X2'=>count($sources),'Giải đấu'=>count(array_unique(array_column($rows,'league')))]); ?>
<div class="utts-lanes"><?php foreach(['mw'=>'1X2','ou'=>'Tài xỉu','ah'=>'Châu Á'] as $mk=>$name): ?><section><h3><?php echo esc_html($name); ?><small><?php echo count(utts_valid_quotes($rows,$mk)); ?> trận</small></h3><?php utts_tiles($rows,$mk,4); ?></section><?php endforeach; ?></div>
<?php echo $rows?utts_card('Bảng tỷ lệ trong 48 giờ tới',utts_mk_table(array_slice($rows,0,12),utts_price_head(),'utts_price_row'),utts_url('odds')):utts_empty('Chưa có tỷ lệ trước trận.'); ?>
<?php echo utts_intro('home'); ?>
</div>
<?php get_footer();
