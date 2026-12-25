<?php
defined('ABSPATH') || exit;
$rows=skli_mk_next(48);

get_header();
?>
<div class="skli-envelope skli-desk">
<header class="skli-cap"><div><small>Soi Kèo Lịch &nbsp; / &nbsp; <?php echo esc_html(skli_date_label(skli_today('Ymd'))); ?></small><h2>Giờ bóng lăn</h2></div><a href="<?php echo esc_url(skli_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skli-annotation"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php $hours=[];foreach(skli_valid_quotes($rows) as $m)$hours[skli_time($m['ts'],'YmdH')][]=$m;ksort($hours); ?>
<nav class="skli-hourbar"><?php foreach($hours as $hour=>$games): ?><a href="#time-<?php echo $hour; ?>"><?php echo esc_html(skli_time($games[0]['ts'],'d/m · H:00')); ?></a><?php endforeach; ?></nav>
<?php foreach($hours as $hour=>$games): ?>
<section class="skli-timeslot" id="time-<?php echo $hour; ?>"><h3><?php echo esc_html(skli_time($games[0]['ts'],'d/m · H:00')); ?></h3><div>
    <?php skli_tiles($games, 'mw', 2); ?>
    <?php if (count($games) > 2): ?>
    <details class="skli-rest">
        <summary>Xem thêm <?php echo count($games) - 2; ?> trận</summary>
        <?php skli_tiles(array_slice($games, 2), 'mw', count($games)); ?>
    </details>
    <?php endif; ?>
</div></section>
<?php endforeach; ?>
<section class="skli-tray skli-listing"><header class="skli-tray-header"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skli_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skli_price_table(array_slice($rows,0,12)):skli_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skli_intro('home'); ?>
</div>
<?php get_footer();
