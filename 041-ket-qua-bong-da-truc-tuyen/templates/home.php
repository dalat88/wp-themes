<?php
defined('ABSPATH') || exit;

$done = s103_settled();
$chief = s103_chief($done['items']);
$n = s103_fb_totals($done['items']);
$live = s103_fb_live();
$next = s103_fb_hot(12);
$wait = array_slice(s103_event_pick($next['items'], 'ns'), 0, 6);
$table = s103_fb_table(S103_SITE['top_leagues'][0]);
$sheet = s103_view_link(s103_view_key('results'), $done['day'] === s103_day() ? '' : $done['day']);
$label = mb_strtolower(s103_day_label($done['day']));
?>
<header class="s103-subject-block s103-subject-home">
    <h1>Kết quả bóng đá trực tuyến</h1>
    <p><?php echo esc_html($n['done'] ? 'Biên bản ' . $label . ': ' . $n['done'] . ' trận đã đóng dấu, ' . $n['goals'] . ' bàn thắng được ghi.' : 'Chưa có trận nào kết thúc để đóng dấu.'); ?></p>
</header>
<?php
echo s103_live('sheet',
    s103_clause('1', 'Trận đáng ghi nhất', $chief ? 'Chọn trong các trận đã xong ' . $label : 'Đang chờ', $chief ? s103_record($chief) : s103_none($done['all'], 'Con dấu sẽ xuất hiện ở đây khi có trận kết thúc.'))
    . s103_clause('2', 'Các dòng đã chốt', $n['done'] . ' trận, xếp theo giải', ($done['items'] ? s103_groups($done['items'], 9) . '<a class="s103-turn" href="' . esc_url($sheet) . '">Lật đủ ' . $n['done'] . ' trận của ngày</a>' : s103_none($done['all'], 'Danh sách còn trống.')) . s103_stamp($done['all']))
    . s103_clause('3', 'Còn để bút chì', 'Đang đá hoặc sắp đá, chưa đóng dấu', ($live['items'] ? s103_groups($live['items'], 3) : '') . ($wait ? s103_groups($wait, 3) : s103_none($next, 'Không có trận nào chờ ghi.')) . '<a class="s103-turn" href="' . esc_url(s103_url('live')) . '">Mở tỷ số đang chạy</a>')
);
echo s103_clause('4', 'Đếm tay', 'Tỷ số lặp lại nhiều nhất trong ngày', s103_tallies($n) ?: s103_none($done['all'], 'Chưa có gì để đếm.'));
echo s103_clause('5', 'Cộng điểm', $table['league']['name'], ($table['items'] ? s103_rank_table($table['items'][0], (int) $table['league']['id'], 10) : s103_state($table, 'Giải chưa có bảng điểm.')) . '<a class="s103-turn" href="' . esc_url(s103_url('standings')) . '">Bảng điểm các giải khác</a>');
if ($reads = s103_posts(7)) {
    echo s103_clause('6', 'Phụ lục', 'Giải thích cách đọc kết quả', s103_post_grid($reads) . '<a class="s103-turn" href="' . esc_url((string) get_permalink((int) get_option('page_for_posts'))) . '">Toàn bộ phụ lục</a>');
}

if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s103-prose s103-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
