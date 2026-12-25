<?php
defined('ABSPATH') || exit;
$rows=skgd_mk_next(48);

get_header();
?>
<div class="skgd-shellbox skgd-desk">
<header class="skgd-cap"><div><small>Soi Kèo Giải Đấu &nbsp; / &nbsp; <?php echo esc_html(skgd_date_label(skgd_today('Ymd'))); ?></small><h2>Chọn giải đấu</h2></div><a href="<?php echo esc_url(skgd_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skgd-remark"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php $groups=[];foreach($rows as $m)$groups[$m['league']][]=$m; ?>
<nav class="skgd-map" aria-label="Giải có giá"><?php foreach(array_slice($groups,0,8) as $i=>$games):$l=$games[0]['league_rec']; ?>
<a href="#cup-<?php echo $i; ?>"><?php echo skgd_img('leagues',$l['id'],$l['name'],42); ?><b><?php echo esc_html($l['short']); ?></b><small><?php echo count($games); ?> trận ↗</small></a>
<?php endforeach; ?></nav>
<div class="skgd-cups"><?php foreach(array_slice($groups,0,8) as $i=>$games): ?>
<section id="cup-<?php echo $i; ?>" style="scroll-margin-top:110px"><h3><a href="<?php echo esc_url(skgd_league_url($games[0]['league_rec'])); ?>"><?php echo esc_html($games[0]['league_rec']['name']); ?> ↗</a></h3>
<?php echo skgd_slip($games[0]); ?></section>
<?php endforeach; ?></div>
<section class="skgd-tray skgd-boardbox"><header class="skgd-tray-frontline"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skgd_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skgd_price_table(array_slice($rows,0,12)):skgd_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skgd_intro('home'); ?>
</div>
<?php get_footer();
