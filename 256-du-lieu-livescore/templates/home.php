<?php
defined('ABSPATH') || exit;

$live = s193_fb_live();
$day = s193_fb_day(s193_day());
$hot = s193_fb_hot(40);
$next = array_slice(s193_event_pick($hot['items'], 'ns'), 0, 6);
$done = s193_event_pick($day['items'], 'ft');
usort($done, fn ($a, $b) => array(-$a['hot'], -$a['ts']) <=> array(-$b['hot'], -$b['ts']));
$play = array_slice($live['items'], 0, 6);
?>
<section class="s193-capline">
    <div class="s193-holder">
        <div class="s193-capline-say">
            <h1>Dữ liệu livescore chảy từ tệp nguồn tới màn hình</h1>
            <p>Sơ đồ chạy bằng số thật của <?php echo esc_html(mb_strtolower(s193_weekday(s193_day())) . ' ' . s193_time('d/m')); ?>: bốn tệp bên nguồn, một chỗ gom, bốn trạng thái ở đầu ra.</p>
        </div>
        <?php echo s193_live('flow', s193_flow($live, $day, $hot)); ?>
    </div>
</section>
<div class="s193-holder s193-trunk">
    <?php
    echo s193_branch('Đang trong ống', $play ? count($live['items']) . ' trận bóng đang lăn' : 'Chưa có bóng lăn', s193_live('now', $play ? '<div class="s193-wires">' . implode('', array_map('s193_ui_event', $play)) . '</div>' : s193_none($live, 'Lúc này ống đang trống. Trận gần nhất nằm ngay ở nhánh dưới.')), s193_url('live'), 'Mọi trận đang chạy');
    echo s193_branch('Sắp chảy vào', 'Trận được chú ý, gần giờ nhất', $next ? '<div class="s193-wires">' . implode('', array_map('s193_ui_event', $next)) . '</div>' : s193_none($hot, 'Tệp hot.json chưa có trận sắp đá.'), s193_url('fixtures'), 'Lịch theo ngày');
    echo s193_branch('Giải nào đổ vào đâu', 'Bề dày mỗi dòng là số trận', $day['items'] ? s193_river($day['items']) : s193_state($day, 'Hôm nay chưa có trận để vẽ dòng chảy.'), s193_url('schema'), 'Trạng thái lấy từ trường nào');
    echo s193_branch('Đã chốt', $done ? count($done) . ' trận có tỷ số cuối hôm nay' : 'Chưa trận nào xong', $done ? '<div class="s193-wires">' . implode('', array_map('s193_ui_event', array_slice($done, 0, 6))) . '</div>' : s193_none($day, 'Kết quả đầu tiên trong ngày sẽ xuất hiện ở đây.'), s193_url('results'), 'Kết quả đủ các ngày');
    ?>
</div>
<?php if (s193_posts(1)) : ?>
    <section class="s193-read">
        <div class="s193-holder">
            <header>
                <h2>Đọc lần lượt từng khâu</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài<?php echo s193_icon('go', 16); ?></a>
            </header>
            <?php echo s193_line(); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s193-prose s193-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
