<?php
defined('ABSPATH') || exit;
$rows=utli_mk_next(48);
$sources=utli_mk_sources($rows);
get_header();
?>
<div class="utli-casing utli-desk">
<header class="utli-cap"><div><small>Nhà Cái Uy Tín Lịch &nbsp; / &nbsp; <?php echo esc_html(utli_date_label(utli_today('Ymd'))); ?></small><h2>Lịch đối chiếu giá</h2></div><a href="<?php echo esc_url(utli_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utli-memo"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php $hours=[];foreach(utli_valid_quotes($rows) as $m)$hours[utli_time($m['ts'],'YmdH')][]=$m;ksort($hours); ?>
<nav class="utli-hourbar"><?php foreach($hours as $hour=>$games): ?><a href="#time-<?php echo $hour; ?>"><?php echo esc_html(utli_time($games[0]['ts'],'d/m · H:00')); ?></a><?php endforeach; ?></nav>
<?php foreach($hours as $hour=>$games): ?>
<section class="utli-timeslot" id="time-<?php echo $hour; ?>"><h3><?php echo esc_html(utli_time($games[0]['ts'],'d/m · H:00')); ?></h3><div>
    <?php utli_tiles($games, 'mw', 2); ?>
    <?php if (count($games) > 2): ?>
    <details class="utli-rest">
        <summary>Xem thêm <?php echo count($games) - 2; ?> trận</summary>
        <?php utli_tiles(array_slice($games, 2), 'mw', count($games)); ?>
    </details>
    <?php endif; ?>
</div></section>
<?php endforeach; ?>
<?php echo $rows?utli_card('Bảng tỷ lệ trong 48 giờ tới',utli_mk_table(array_slice($rows,0,12),utli_price_head(),'utli_price_row'),utli_url('odds')):utli_empty('Chưa có tỷ lệ trước trận.'); ?>
</div>
<?php echo utli_intro('home'); get_footer();
