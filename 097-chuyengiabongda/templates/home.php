<?php
defined('ABSPATH') || exit;

$focus = s233_focus(3);
$known = array_map(fn ($m) => $m['event']['id'], $focus['items']);
$next = s233_od_next(40);
$rest = array_slice(array_values(array_filter($next['items'], fn ($e) => $e['chance'] && !in_array($e['id'], $known, true))), 0, 10);
$day = s233_day(-1);
$tally = s233_tally(s233_fb_chances($day, false)['items']);
?>
<section class="s233-set">
    <div class="s233-casing">
        <div class="s233-set-head">
            <h1>Bàn tròn nhận định, không cần chuyên gia bóng&nbsp;đá đứng tên</h1>
            <p>Ba ghế là ba khả năng của một trận. Mỗi ghế chỉ được giữ những số liệu ủng hộ mình. Bạn ngồi giữa và tự cân.</p>
        </div>
        <?php if ($focus['items']) : ?>
            <div class="s233-set-tabs" role="group" aria-label="Chọn trận lên bàn">
                <?php foreach ($focus['items'] as $i => $m) : ?>
                    <button type="button" data-seat-tab="ban-<?php echo $i + 1; ?>" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>"><small><?php echo esc_html(s233_time('H:i d/m', $m['event']['ts'])); ?></small><?php echo esc_html($m['event']['home']['name'] . ' – ' . $m['event']['away']['name']); ?></button>
                <?php endforeach; ?>
            </div>
            <?php
            foreach ($focus['items'] as $i => $m) {
                echo s233_round_table($m, $i);
            }
            ?>
        <?php else : ?>
            <?php echo s233_state($focus, 'Chưa có trận lớn nào để đưa lên bàn.'); ?>
        <?php endif; ?>
    </div>
</section>
<div class="s233-casing s233-after">
    <?php
    echo s233_section('Những bàn kế tiếp', $rest ? '<div class="s233-minis">' . implode('', array_map('s233_small_table', $rest)) . '</div>' : s233_none($next, 'Nguồn chưa có giá cho các trận sắp đá.'), s233_url('tips'), 'Các trận lớn');
    if ($tally['all'] > 5) {
        $hit = 100 * $tally['hit'] / $tally['all'];
        echo '<section class="s233-check"><div><h2>Ghế được tin nhất có đúng không?</h2><p>Ngày ' . esc_html(s233_time('d/m', s233_day_ts($day))) . ' có ' . $tally['all'] . ' trận vừa có giá trước trận vừa có kết quả. Ghế mang phần trăm cao nhất đúng ở <b>' . $tally['hit'] . ' trận</b>, sai ở ' . ($tally['all'] - $tally['hit']) . ' trận. Chủ nhà thắng ' . $tally['home'] . ', hoà ' . $tally['draw'] . ', khách thắng ' . $tally['away'] . '.</p><a class="s233-section-link" href="' . esc_url(s233_url('results')) . '">Xem kết quả từng trận' . s233_icon('go', 16) . '</a></div><p class="s233-check-dial"><svg viewBox="0 0 200 112" aria-hidden="true"><path d="M16 104a84 84 0 0 1 168 0" pathLength="100"/><path d="M16 104a84 84 0 0 1 168 0" pathLength="100" stroke-dasharray="' . round($hit) . ' 100"/></svg><b>' . round($hit) . '%</b></p></section>';
    }
    echo s233_posts_zone('Đọc trước giờ lên bàn', 3);
    echo s233_od_note();
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s233-prose s233-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
