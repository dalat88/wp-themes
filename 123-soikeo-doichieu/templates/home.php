<?php
defined('ABSPATH') || exit;
$rows=skdc_mk_next(48);

get_header();
?>
<div class="skdc-outer skdc-desk">
<header class="skdc-cap"><div><small>Soi Kèo Đối Chiếu &nbsp; / &nbsp; <?php echo esc_html(skdc_date_label(skdc_today('Ymd'))); ?></small><h2>Chọn trận để so sánh</h2></div><a href="<?php echo esc_url(skdc_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skdc-remark"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php $multi=array_slice(array_filter($rows,fn($m)=>count(skdc_prices_by_source($m))>1),0,5);
if(!$multi)echo skdc_empty('Chưa có trận với nhiều nguồn giá.'); ?>
<div class="skdc-choicebit"><?php foreach($multi as $i=>$m): ?>
<input type="radio" id="pick-<?php echo $i; ?>" name="pick" <?php checked($i,0); ?>>
<label for="pick-<?php echo $i; ?>"><?php echo esc_html($m['home']['name'].' – '.$m['away']['name']); ?><small><?php echo count(skdc_prices_by_source($m)); ?> nguồn 1X2</small></label>
<div><?php echo skdc_mk_compare_card($m); ?></div>
<?php endforeach; ?></div>
<section class="skdc-compartment skdc-matchboard"><header class="skdc-compartment-upperbar"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skdc_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skdc_price_table(array_slice($rows,0,12)):skdc_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skdc_intro('home'); ?>
</div>
<?php get_footer();
