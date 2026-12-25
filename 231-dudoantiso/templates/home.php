<?php
defined('ABSPATH') || exit;

$list = s232_od_next(60);
$good = array_values(array_filter($list['items'], fn ($e) => count($e['cs']) > 14 && max(array_map('floatval', $e['cs'])) > 20));
$first = $good ? array_shift($good) : null;
$day = s232_day(-1);
$past = s232_fb_totals(s232_fb_day($day)['items']);
$hit = $past['done'] ? current($past['scores']) : 0;
?>
<section class="s232-roll">
    <div class="s232-envelope s232-roll-in">
        <div class="s232-roll-say">
            <h1>Dự đoán tỷ số bóng&nbsp;đá hôm nay</h1>
            <?php if ($first) : ?>
                <p>Hai bánh răng dừng ở tỷ số dễ xảy ra nhất của trận <?php echo esc_html($first['home']['name'] . ' gặp ' . $first['away']['name']); ?>, bóng lăn <?php echo esc_html(s232_time('H:i d/m', $first['ts'])); ?>. Bấm tỷ số khác để quay sang và xem nó hiếm tới đâu.</p>
                <?php echo s232_od_matrix($first); ?>
                <?php if ($first['url'] !== '') : ?>
                    <a class="s232-button" href="<?php echo esc_url($first['url']); ?>">Số liệu của trận này</a>
                <?php endif; ?>
            <?php else : ?>
                <p>Nguồn chưa mở giá tỷ số cho trận nào sắp đá.</p>
            <?php endif; ?>
        </div>
        <?php echo $first ? s232_machine($first) : s232_none($list, 'Giá tỷ số thường có từ một, hai ngày trước trận.'); ?>
    </div>
</section>
<div class="s232-envelope s232-rolls">
    <?php
    echo s232_section('Các trận tiếp theo', $good ? '<div class="s232-throws">' . implode('', array_map('s232_throw', array_slice($good, 0, 9))) . '</div>' : '', s232_url('scores'), 'Mọi trận trong ngày');
    if ($past['done']) {
        echo s232_section('Hôm qua tỷ số nào ra nhiều', '<div class="s232-came-box"><p>' . $past['done'] . ' trận đã chốt ngày ' . esc_html(s232_time('d/m', s232_day_ts($day))) . ', trung bình ' . s232_number($past['goals'] / $past['done'], 2) . ' bàn. Tỷ số gặp nhiều nhất là <b>' . esc_html((string) array_key_first($past['scores'])) . '</b>, chiếm ' . round(100 * $hit / $past['done']) . '% số trận. Đó là lý do một dự đoán tỷ số đúng vẫn luôn là chuyện hiếm.</p>' . s232_came($past['scores']) . '</div>', s232_url('results'), 'Kết quả từng trận');
    }
    echo s232_posts_zone('Đọc thêm về tỷ số', 4);
    echo s232_od_note();
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s232-prose s232-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
