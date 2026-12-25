<?php
defined('ABSPATH') || exit;
$rows=skpr_mk_next(48);

get_header();
?>
<div class="skpr-shellbox skpr-desk">
<header class="skpr-cap"><div><small>Soi Kèo Prime &nbsp; / &nbsp; <?php echo esc_html(skpr_date_label(skpr_today('Ymd'))); ?></small><h2>Trận đáng chú ý</h2></div><a href="<?php echo esc_url(skpr_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skpr-sidenote"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php if($rows): $soon=array_slice($rows,1);usort($soon,fn($a,$b)=>$a['ts']<=>$b['ts']); ?>
<div class="skpr-focus"><section><h3>Trận tiêu điểm</h3><?php echo skpr_slip($rows[0]); ?></section>
<aside><h3>Gần giờ bóng lăn</h3><?php foreach(array_slice($soon,0,5) as $m): ?>
<div><?php echo skpr_mk_when($m),skpr_mk_teams($m,22),skpr_mk_chance($m); ?></div>
<?php endforeach; ?></aside></div><?php endif; ?>
<section class="skpr-unit skpr-matchboard"><header class="skpr-unit-frontline"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skpr_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skpr_price_table(array_slice($rows,0,12)):skpr_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skpr_intro('home'); ?>
</div>
<?php get_footer();
