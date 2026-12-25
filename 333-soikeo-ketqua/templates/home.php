<?php
defined('ABSPATH') || exit;
$rows=skkq_mk_next(48);

get_header();
?>
<div class="skkq-envelope skkq-desk">
<header class="skkq-cap"><div><small>Soi Kèo Kết Quả &nbsp; / &nbsp; <?php echo esc_html(skkq_date_label(skkq_today('Ymd'))); ?></small><h2>Tỷ số và tổng bàn</h2></div><a href="<?php echo esc_url(skkq_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skkq-memo"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php
$day=skkq_today('Ymd',-1);
$feed=skkq_match_feed('fixtures/'.$day.'.json');
$prices=array_column(skkq_mk_day($day),null,'id');
$past=is_wp_error($feed)?[]:array_filter($feed['matches'],fn($m)=>skkq_state($m)==='done'&&is_numeric($m['gh'])&&is_numeric($m['ga'])&&isset($prices[$m['id']]['odds']['ou'][0]));
usort($past,fn($a,$b)=>$b['ts']<=>$a['ts']);
?>
<section><h3>Chung cuộc · <?php echo esc_html(skkq_date_label($day)); ?></h3>
<?php if(!$past)echo skkq_empty('Chưa có trận kết thúc kèm mốc tài xỉu.'); ?>
<div class="skkq-finals"><?php foreach(array_slice($past,0,9) as $m): $q=$prices[$m['id']]; ?>
<a href="<?php echo esc_url(skkq_match_url($q)); ?>"><header><?php echo esc_html($q['league_rec']['short'].' · '.skkq_time($m['ts'],'H:i')); ?></header>
<?php foreach(['home'=>'gh','away'=>'ga'] as $side=>$score):$t=$m[$side]; ?>
<div><?php echo skkq_img('teams',$t['logo'],$t['name'],26),esc_html($t['name']); ?><b><?php echo (int)$m[$score]; ?></b></div>
<?php endforeach; ?><footer>Tổng bàn <strong><?php echo (int)$m['gh']+(int)$m['ga']; ?></strong> · Mốc tài xỉu <strong><?php echo esc_html($q['odds']['ou'][0]); ?></strong></footer></a>
<?php endforeach; ?></div></section>
<section class="skkq-slab skkq-matchboard"><header class="skkq-slab-masthead"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skkq_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skkq_price_table(array_slice($rows,0,12)):skkq_empty('Chưa có tỷ lệ trước trận.'); ?></section>
</div>
<?php echo skkq_intro('home'); get_footer();
