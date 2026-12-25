<?php
defined('ABSPATH') || exit;

function s103_boxes(array $e): string
{
    $box = fn (array $t) => '<b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b>';
    return $e['home']['score'] === '' || $e['away']['score'] === '' ? '<span class="s103-boxes s103-boxes-time">' . esc_html($e['state'] === 'off' ? 'Hoãn' : s103_time('H:i', $e['ts'])) . '</span>' : '<span class="s103-boxes">' . $box($e['home']) . $box($e['away']) . '</span>';
}

function s103_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s103-essay-' . $at . ($t['win'] ? ' s103-essay-won' : '') . '">' . s103_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $say = match ($e['state']) {
        'ft' => $e['label'] === 'Kết thúc' ? 'Chốt' : $e['label'],
        'ns' => s103_time('d/m', $e['ts']),
        default => $e['label'],
    };
    return s103_event_open($e, 's103-essay')
        . $side($e['home'], 'one') . s103_boxes($e) . $side($e['away'], 'two')
        . '<span class="s103-essay-note">' . esc_html($e['note']) . '</span><span class="s103-essay-say">' . esc_html($say) . '</span>'
        . s103_event_close($e);
}

function s103_ui_post(array $p): string
{
    return '<article class="s103-annex"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><i></i><time datetime="' . esc_attr(s103_time('c', $p['ts'])) . '">' . esc_html(s103_time('d/m/Y', $p['ts'])) . '</time><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s103_clause(string $no, string $title, string $aside, string $body): string
{
    return '<section class="s103-clause"><header><span>' . esc_html($no) . '</span><h2>' . esc_html($title) . '</h2><p>' . esc_html($aside) . '</p></header><div>' . $body . '</div></section>';
}

function s103_settled(): array
{
    foreach (array(0, -1) as $i) {
        $day = s103_fb_day(s103_day($i));
        $items = s103_event_pick($day['items'], 'ft');
        if ($items) {
            break;
        }
    }
    return array('day' => s103_day($i), 'all' => $day, 'items' => $items);
}

function s103_chief(array $items): ?array
{
    $top = array_flip(S103_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], -$a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], -$b['ts']));
    return $items[0] ?? null;
}

function s103_record(array $e): string
{
    $side = fn (array $t, string $name) => '<div class="s103-record-side"><small>' . $name . '</small>' . s103_logo($t, 56) . '<strong>' . esc_html($t['name']) . '</strong></div>';
    $facts = '';
    foreach (array('Giải' => $e['league']['name'], 'Vòng' => $e['round'], 'Bóng lăn' => s103_time('H:i d/m/Y', $e['ts']), 'Sân' => $e['venue'], 'Ghi thêm' => $e['note']) as $name => $value) {
        $facts .= $value === '' ? '' : '<div><dt>' . $name . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<div class="s103-record">' . $side($e['home'], 'Đội chủ nhà') . '<p class="s103-record-score"><b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b></p>' . $side($e['away'], 'Đội khách')
        . '<p class="s103-seal"><b>Đã chốt</b><span>' . esc_html(s103_time('d/m/Y', $e['ts'])) . '</span></p><dl class="s103-record-facts">' . $facts . '</dl>'
        . ($e['url'] !== '' ? '<a class="s103-record-go" href="' . esc_url($e['url']) . '">Đọc diễn biến trận này</a>' : '') . '</div>';
}

function s103_tally(int $n): string
{
    $path = '';
    $x = 4;
    foreach (range(1, $n) as $i) {
        if ($i % 5 === 0) {
            $path .= 'M' . ($x - 31) . ' 24L' . ($x + 1) . ' 6';
            $x += 12;
        } else {
            $path .= 'M' . $x . ' 4l-1 22';
            $x += 8;
        }
    }
    return '<svg class="s103-tally" width="' . ($x + 4) . '" height="30" viewBox="0 0 ' . ($x + 4) . ' 30" aria-hidden="true"><path d="' . $path . '"/></svg>';
}

function s103_tallies(array $n): string
{
    $html = '';
    foreach (array_slice($n['scores'], 0, 6, true) as $score => $k) {
        $html .= '<li><b>' . esc_html((string) $score) . '</b>' . s103_tally(min(40, $k)) . '<span>' . $k . ' trận</span></li>';
    }
    return $html === '' ? '' : '<ul class="s103-tallies">' . $html . '</ul>';
}

function s103_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s103-subject-block">' . s103_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s103_match_head(array $m): string
{
    $e = $m['event'];
    if ($e['state'] === 'ft') {
        return s103_record(array('url' => '') + $e);
    }
    $side = fn (array $t) => '<div class="s103-record-side">' . s103_logo($t, 56) . '<strong>' . esc_html($t['name']) . '</strong></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s103-record s103-record-open">' . $side($e['home']) . '<p class="s103-record-score">' . ($e['home']['score'] === '' ? '<b class="s103-record-hour">' . esc_html(s103_time('H:i', $e['ts'])) . '</b>' : '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>') . '</p>' . $side($e['away']) . '<p class="s103-record-say">' . esc_html($e['state'] === 'ns' ? 'Chưa đá, ' . mb_strtolower(s103_day_label(s103_time('Y-m-d', $e['ts']))) : $e['label']) . '</p><p class="s103-record-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}

add_action('s103_content_imported', static function () {
    $copy = array(
        'tra-cuu-ket-qua' => 'Bạn nhớ trận đá vào rạng sáng thứ Hai, còn tấm ảnh bạn bè gửi lại ghi tối Chủ nhật. Mục Tra cứu kết quả tập hợp cách lần theo giờ bóng lăn, tên giải và thứ tự chủ khách để tìm cùng một trận ở hai bảng khác nhau. Khi chỉ còn tên viết tắt của đội, hãy bắt đầu từ lịch giải.',
        'ket-qua-chinh-thuc' => 'Tỷ số trên màn hình lúc trọng tài thổi còi có thể khác kết quả dùng để tính điểm về sau. Các bài ở đây giúp bạn nhận ra phần nào đã được nguồn chuyển sang trạng thái kết thúc, phần nào còn phải chờ quyết định của ban tổ chức và khi nào nên tìm lại biên bản của trận.',
        'ket-qua-tran-cup' => 'Có trận đội chủ nhà thắng khi rời sân mà vẫn nhường vé đi tiếp cho đối thủ. Để đọc lại một cặp đấu như thế, giữ riêng kết quả lượt đi, lượt về và những gì diễn ra sau hai hiệp chính. Mục này giải thích cách nhận ra tỷ số nào thuộc trận đang xem và tỷ số nào quyết định cả cặp đấu.',
        'tu-ket-qua-den-diem-so' => 'Một trận hòa bổ sung một điểm cho mỗi bên nhưng có thể đưa cả hai đội xuống dưới đối thủ vừa thắng ở sân khác. Khi xem các bài tính điểm, hãy đặt bảng trước vòng đấu cạnh bảng sau vòng đấu rồi đối chiếu số trận. Nhờ thế bạn còn nhận ra những đội đang chờ đá bù.',
        'kiem-tra-va-doi-chieu' => 'Hai người cùng gửi ảnh kết quả, một ảnh ghi 2–1 còn ảnh kia ghi 1–2. Hãy xem họ có đặt cùng đội ở bên trái hay không. Những bài về kiểm tra và đối chiếu dành cho các trường hợp lệch thứ tự, lệch thời điểm cập nhật hoặc lấy nhầm tỷ số lúc nghỉ làm kết quả cuối cùng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s103_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s103_intro_added', 1);
        }
    }
});
