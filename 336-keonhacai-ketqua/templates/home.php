<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knkq_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knkq-envelope knkq-desk">
<header class="knkq-cap"><div><small>Kèo Nhà Cái Kết Quả &nbsp; / &nbsp; <?php echo esc_html(knkq_date_label(knkq_today())); ?></small><h1 data-page-h1>Đối chiếu tỷ số và kèo</h1></div><a href="<?php echo esc_url(knkq_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<?php echo knkq_keo_results(30)?:knkq_empty('Chưa đủ dữ liệu đối chiếu hôm qua.'); ?>
<?php echo knkq_keo_board(8); ?>

</div>
<?php echo knkq_intro('home'); get_footer();
