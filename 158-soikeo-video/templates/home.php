<?php
defined('ABSPATH') || exit;
$rows=skvd_mk_next(48);

get_header();
?>
<div class="skvd-holder skvd-desk">
<header class="skvd-cap"><div><small>Soi Kèo Video &nbsp; / &nbsp; <?php echo esc_html(skvd_date_label(skvd_today('Ymd'))); ?></small><h2>Góc video bóng đá</h2></div><a href="<?php echo esc_url(skvd_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="skvd-notation"><b>18+</b> Dữ liệu từ API, theo giờ Việt Nam. Chỉ để tham khảo.</p>
<?php $clips=skvd_mk_videos()['news']; ?>
<section class="skvd-cinema"><h3>Video bóng đá mới nhất</h3><?php echo $clips?skvd_mk_video_grid(array_slice($clips,0,5)):skvd_empty('Chưa có video.'); ?></section>
<section class="skvd-section skvd-listing"><header class="skvd-section-crown"><h2>Bảng giá trước trận · 48 giờ tới</h2><a href="<?php echo esc_url(skvd_url('odds')); ?>">Xem theo ngày →</a></header>
<?php echo $rows?skvd_price_table(array_slice($rows,0,12)):skvd_empty('Chưa có tỷ lệ trước trận.'); ?></section>
<?php echo skvd_intro('home'); ?>
</div>
<?php get_footer();
