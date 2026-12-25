<?php
defined('ABSPATH') || exit;
$rows=utgd_mk_next(48);
$sources=utgd_mk_sources($rows);
get_header();
?>
<div class="utgd-container utgd-desk">
<header class="utgd-cap"><div><small>Nhà Cái Uy Tín Giải Đấu &nbsp; / &nbsp; <?php echo esc_html(utgd_date_label(utgd_today('Ymd'))); ?></small><h2>Bảng giá theo giải</h2></div><a href="<?php echo esc_url(utgd_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utgd-annotation"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php $groups=[];foreach($rows as $m)$groups[$m['league']][]=$m; ?>
<nav class="utgd-map" aria-label="Giải có giá"><?php foreach(array_slice($groups,0,12) as $games):$l=$games[0]['league_rec']; ?>
<a href="<?php echo esc_url(utgd_league_url($l)); ?>"><?php echo utgd_img('leagues',$l['id'],$l['name'],42); ?><b><?php echo esc_html($l['short']); ?></b><small><?php echo count($games); ?> trận ↗</small></a>
<?php endforeach; ?></nav>
<?php echo $rows?utgd_card('Bảng tỷ lệ trong 48 giờ tới',utgd_mk_table(array_slice($rows,0,12),utgd_price_head(),'utgd_price_row'),utgd_url('odds')):utgd_empty('Chưa có tỷ lệ trước trận.'); ?>
</div>
<?php echo utgd_intro('home'); get_footer();
