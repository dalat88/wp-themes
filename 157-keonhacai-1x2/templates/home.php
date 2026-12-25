<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knmw_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knmw-outer knmw-desk">
<header class="knmw-cap"><div><small>Kèo Nhà Cái 1X2 &nbsp; / &nbsp; <?php echo esc_html(knmw_date_label(knmw_today())); ?></small><h1 data-page-h1>Ba cửa trận đấu</h1></div><a href="<?php echo esc_url(knmw_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<div class="knmw-sheet"><?php knmw_tiles($pool,'mw',15); ?></div>
<?php echo knmw_insights(4); ?>

<?php echo knmw_intro('home'); ?>
</div>
<?php get_footer();
