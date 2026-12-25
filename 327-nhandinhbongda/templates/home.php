<?php
defined('ABSPATH') || exit;

$focus = s231_focus(3);
$next = s231_od_next(40);
$known = array_map(fn ($m) => $m['event']['id'], $focus['items']);
$rest = array_slice(array_values(array_filter($next['items'], fn ($e) => $e['chance'] && !in_array($e['id'], $known, true))), 0, 8);
$today = count(array_filter($next['items'], fn ($e) => s231_time('Y-m-d', $e['ts']) === s231_day()));
$stories = s231_stories_fresh(4, S231_SITE['top_leagues']);
$no = count($focus['items']);
?>
<div class="s231-letter">
    <header class="s231-letter-head">
        <p>Thư toà soạn, số <?php echo esc_html(s231_time('z') + 1); ?></p>
        <h1>Nhận định bóng&nbsp;đá hôm nay</h1>
    </header>
    <div class="s231-letter-open">
        <p>Gửi bạn đọc,</p>
        <p class="s231-letter-first">Thư hôm nay mở đầu bằng <?php echo $no > 1 ? $no . ' trận lớn gần nhất' : 'trận lớn gần nhất'; ?>, sau đó là các trận sắp đá<?php echo $today ? ' trong ngày' : ''; ?>. Mỗi mục ghi bên nào được đánh giá cao hơn, phong độ có khớp với mức giá không, và chỗ nào số liệu còn cãi nhau. Con số lấy ở đâu thì có ghi chú cuối thư.</p>
    </div>
    <?php
    foreach ($focus['items'] as $i => $m) {
        echo s231_letter_item($m, $i + 1);
    }
    if (!$focus['items']) {
        echo s231_state($focus, 'Chưa có trận lớn nào sắp đá.');
    }
    ?>
    <section class="s231-letter-rest">
        <h2>Nói nhanh các trận khác</h2>
        <?php if ($rest) : ?>
            <ol>
                <?php
                foreach ($rest as $i => $e) {
                    echo s231_letter_short($e, $no + $i + 1);
                }
                ?>
            </ol>
        <?php else : ?>
            <?php echo s231_none($next, 'Nguồn chưa có giá cho các trận còn lại.'); ?>
        <?php endif; ?>
        <p class="s231-letter-more"><a href="<?php echo esc_url(s231_url('tips')); ?>">Đọc tiếp các trận lớn trong tuần</a> hoặc <a href="<?php echo esc_url(s231_url('predict')); ?>">xem xác suất mọi trận hôm nay</a>.</p>
    </section>
    <?php if ($stories['items']) : ?>
        <section class="s231-letter-ps">
            <h2>Tái bút, về các trận vừa xong</h2>
            <?php foreach ($stories['items'] as $s) : ?>
                <p><?php echo $s['event']['url'] !== '' ? '<a href="' . esc_url($s['event']['url']) . '">' . esc_html($s['title']) . '</a>' : '<b>' . esc_html($s['title']) . '</b>'; ?>. <?php echo esc_html($s['text']); ?></p>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <?php echo s231_posts_zone('Thư cũ', 4); ?>
    <aside class="s231-letter-notes" aria-label="Ghi chú cuối thư">
        <ol>
            <li id="ghi-chu-1">Phần trăm đổi từ giá 1X2 của nguồn dữ liệu, đã bỏ phần lợi nhuận. Ba cửa cộng lại bằng một trăm.</li>
            <li id="ghi-chu-2">Thắng ba điểm, hoà một điểm, tính trên mọi giải mà nguồn ghi nhận. <a href="<?php echo esc_url(s231_url('form')); ?>">Bảng phong độ theo giải</a>.</li>
            <li id="ghi-chu-3">Chỉ đếm các lần gặp có trong nguồn. <a href="<?php echo esc_url(s231_url('h2h')); ?>">Lịch sử đối đầu từng cặp</a>.</li>
        </ol>
        <?php echo s231_od_note(); ?>
    </aside>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s231-prose s231-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
