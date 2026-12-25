<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knli_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knli-container knli-desk">
<header class="knli-cap"><div><small>Kèo Nhà Cái Lịch &nbsp; / &nbsp; <?php echo esc_html(knli_date_label(knli_today())); ?></small><h1 data-page-h1>Lịch kèo theo giờ đấu</h1></div><a href="<?php echo esc_url(knli_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<?php $hours=[];foreach(knli_market_rows($pool,'mw') as $m)$hours[knli_time($m['ts'],'d/m · H:00')][]=$m; ?>
<nav class="knli-hours"><?php foreach(array_keys($hours) as $i=>$hour): ?><a href="#slot-<?php echo $i; ?>"><?php echo esc_html($hour); ?></a><?php endforeach; ?></nav>
<?php if(!$hours)echo knli_keo_board();foreach(array_values($hours) as $i=>$rows): ?>
<section id="slot-<?php echo $i; ?>" class="knli-slot"><h2><?php echo esc_html(array_keys($hours)[$i]); ?></h2><div>
    <?php knli_tiles($rows, 'mw', 3); ?>
    <?php if (count($rows) > 3): ?>
    <details class="knli-rest">
        <summary>Xem thêm <?php echo count($rows) - 3; ?> trận</summary>
        <?php knli_tiles(array_slice($rows, 3), 'mw', count($rows)); ?>
    </details>
    <?php endif; ?>
</div></section>
<?php endforeach; ?>

</div>
<?php echo knli_intro('home'); get_footer();
