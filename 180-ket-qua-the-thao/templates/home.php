<?php
defined('ABSPATH') || exit;

$span = s198_sp_span(-1, 0);
$sets = s198_by_sport(array_values(array_filter(s198_event_pick($span['items'], 'ft'), fn ($e) => $e['home']['score'] !== '')));
$all = array_sum(array_map('count', $sets));
?>
<section class="s198-casing s198-award">
    <h1>Kết quả thể thao lên bục</h1>
    <p>Ba môn xong nhiều trận nhất từ <?php echo esc_html(mb_strtolower(s198_day_label(s198_day(-1)))); ?> tới nay, trong tổng số <?php echo $all; ?> trận đã có tỷ số cuối.</p>
    <?php echo $sets ? s198_podium($sets) : s198_none($span, 'Nguồn chưa chốt kết quả nào trong hai ngày qua.'); ?>
    <p class="s198-award-go"><a href="<?php echo esc_url(s198_view_link('sport-done')); ?>">Mở bảng kết quả đầy đủ</a><a href="<?php echo esc_url(s198_url('sport-day')); ?>">Trận đang đấu và sắp đấu</a></p>
</section>
<?php if ($sets) : ?>
    <section class="s198-hall">
        <div class="s198-casing">
            <h2>Bảng tổng sắp hai ngày</h2>
            <p>Môn nào cũng có bên thắng, riêng cột hoà thì không phải môn nào cũng dùng tới.</p>
            <?php echo s198_tally($sets); ?>
        </div>
    </section>
    <section class="s198-casing s198-widest">
        <h2>Thắng cách biệt nhất từng môn</h2>
        <?php echo s198_records($sets); ?>
    </section>
<?php endif; ?>
<?php if ($reads = s198_posts(6)) : ?>
    <section class="s198-casing s198-scrolls">
        <h2>Đọc cho đúng một kết quả</h2>
        <p>Hiệp phụ, luân lưu, hoãn, huỷ: mỗi môn ghi một kiểu.</p>
        <?php echo s198_post_grid($reads); ?>
        <p class="s198-award-go"><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a></p>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s198-prose s198-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
