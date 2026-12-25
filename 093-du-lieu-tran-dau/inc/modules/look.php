<?php
defined('ABSPATH') || exit;

function s196_cell(string $key, string $name, string $html, string $class = ''): string
{
    return '<div class="s196-cell' . ($class !== '' ? ' s196-cell-' . $class : '') . '"><dt><code>' . esc_html($key) . '</code> ' . esc_html($name) . '</dt><dd>' . $html . '</dd></div>';
}

function s196_cells(array $e): string
{
    $half = trim(str_replace('Hiệp 1:', '', (string) $e['note']));
    $rows = array(
        array('lg', 'giải', $e['league']['name']),
        array('rd', 'vòng', $e['round']),
        array('ts', 'giờ đá', s196_time('H:i d/m/Y', $e['ts'])),
        array('vid', 'sân', $e['venue']),
        array('hth, hta', 'hiệp 1', $half),
        array('sts', 'trạng thái', $e['state'] === 'ns' ? 'Chưa đá' : $e['label']),
    );
    $html = '';
    foreach ($rows as [$key, $name, $value]) {
        $html .= (string) $value !== '' ? s196_cell($key, $name, esc_html((string) $value)) : '';
    }
    return $html;
}

function s196_ui_event(array $e): string
{
    $team = fn (array $t) => '<span class="s196-crate-team' . ($t['win'] ? ' s196-crate-won' : '') . '">' . s196_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html($t['score'] === '' ? '–' : (string) $t['score']) . '</b></span>';
    return '<details class="s196-crate s196-is-' . esc_attr($e['state']) . '"' . s196_event_attrs($e) . '><summary><span class="s196-crate-when"><b>' . esc_html(s196_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? s196_time('d/m', $e['ts']) : $e['label']) . '</small></span><span class="s196-crate-teams">' . $team($e['home']) . $team($e['away']) . '</span>' . s196_icon('down', 18) . '</summary><dl class="s196-crate-in">' . s196_cells($e) . '</dl>'
        . ($e['url'] !== '' ? '<p class="s196-crate-go"><a href="' . esc_url($e['url']) . '">Mở trang trận<span class="s196-sr"> ' . esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']) . '</span></a></p>' : '') . '</details>';
}

function s196_ui_post(array $p): string
{
    return '<article class="s196-object"><a href="' . esc_url($p['url']) . '"><h3><code aria-hidden="true">title:</code> ' . esc_html($p['title']) . '</h3><p><span><code aria-hidden="true">cat:</code> ' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s196_time('c', $p['ts'])) . '"><code aria-hidden="true">date:</code> ' . esc_html(s196_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s196_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s196-canvas-head">' . s196_crumbs() . '<h1 class="s196-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s196-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s196_unpacked(array $e): string
{
    $open = $e['home']['score'] === '';
    $team = fn (array $t, string $key, string $goal, string $name) => '<div class="s196-cell s196-cell-team' . ($t['win'] ? ' s196-cell-won' : '') . '"><dt><code>' . $key . '</code> ' . $name . '</dt><dd>' . s196_logo($t, 56) . '<strong>' . esc_html($t['name']) . '</strong><span class="s196-cell-goal"><i><code>' . $goal . '</code> bàn</i><b>' . esc_html($open ? '–' : (string) $t['score']) . '</b></span></dd></div>';
    return '<article class="s196-unpacked s196-is-' . esc_attr($e['state']) . '"><h2><code>id</code> ' . esc_html((string) $e['id']) . ' <span>' . esc_html($e['state'] === 'ns' ? 'Sắp đá' : $e['label']) . '</span></h2><dl>'
        . $team($e['home'], 'h', 'gh', 'đội nhà') . $team($e['away'], 'a', 'ga', 'đội khách') . s196_cells($e) . '</dl>'
        . ($e['url'] !== '' ? '<p class="s196-crate-go"><a href="' . esc_url($e['url']) . '">Mở trang trận</a></p>' : '') . '</article>';
}

function s196_treemap(array $events): string
{
    $groups = s196_event_groups($events);
    usort($groups, fn ($a, $b) => count($b['items']) <=> count($a['items']));
    $room = array(8, 8, 4, 2, 2, 2, 2);
    $html = '';
    foreach (array_slice($groups, 0, 13) as $i => $g) {
        $l = $g['league'];
        $n = count($g['items']);
        usort($g['items'], fn ($a, $b) => array($a['state'] === 'live' ? 0 : 1, $a['ts']) <=> array($b['state'] === 'live' ? 0 : 1, $b['ts']));
        $show = array_slice($g['items'], 0, $room[$i] ?? 0);
        $size = $i < 3 ? $i + 1 : ($i < 7 ? 4 : 5);
        $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
        $html .= '<section class="s196-tree-box s196-tree-' . $size . '"><h3>' . s196_league_mark($l) . '<span>' . $name . '</span></h3>'
            . ($show ? '<div class="s196-tree-in">' . implode('', array_map('s196_tiny', $show)) . '</div>' : '')
            . '<p><b>' . $n . '</b> trận' . ($show && $n > count($show) ? ', hiện ' . count($show) : '') . '</p></section>';
    }
    $rest = array_slice($groups, 13);
    if ($rest) {
        $html .= '<a class="s196-tree-rest" href="' . esc_url(s196_url('fixtures')) . '">Còn ' . count($rest) . ' hộp giải khác với ' . array_sum(array_map(fn ($g) => count($g['items']), $rest)) . ' trận, mở ở trang lịch thi đấu' . s196_icon('go', 18) . '</a>';
    }
    return '<div class="s196-tree">' . $html . '</div>';
}

function s196_tiny(array $e): string
{
    $row = fn (array $t) => '<span' . ($t['win'] ? ' class="s196-crate-won"' : '') . '><em>' . esc_html($t['name']) . '</em><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s196_event_open($e, 's196-tiny') . '<time>' . esc_html($e['state'] === 'live' ? $e['label'] : s196_time('H:i', $e['ts'])) . '</time>' . $row($e['home']) . $row($e['away']) . s196_event_close($e);
}

add_action('s196_content_imported', static function () {
    $copy = array(
        'ban-ghi-tran' => 'Một dòng trận có thể dài hơn phần bạn nhìn thấy trên màn hình. Hãy bắt đầu từ mã trận và hai mã đội, sau đó tìm vị trí tỷ số. Khi thử cách đọc trên một trận đã biết kết quả, bạn sẽ dễ nhận ra mình đã lấy nhầm mã đội hay nhầm số bàn ở hiệp đầu.',
        'dien-bien-tran' => 'Nếu hai sự kiện cùng hiện ở phút 45, bạn cần thêm tên đội và loại sự kiện để phân biệt. Hãy giữ cả phần thời gian bù giờ nếu nguồn cung cấp. Khi so với video, bạn còn cần biết mốc đang nhìn là phút của trận đấu hay thời gian chạy của đoạn phim đã được cắt ngắn.',
        'doi-hinh-tran' => 'Muốn biết một cầu thủ có đá chính trong lần hai đội gặp nhau gần nhất, bạn hãy tìm danh sách của trận đó trước. Danh sách cả mùa có thể bao gồm nhiều người vắng mặt hôm ấy. Khi xem dữ liệu thay người, giữ lại cả tên người rời sân và tên người vào thay ở cùng thời điểm.',
        'thong-ke-tran-json' => 'Hai số nằm cạnh nhau trong một bảng thống kê thường cần thêm tên đội và đơn vị để có nghĩa. Bạn có thể tự kiểm tra bằng cách chọn một chỉ số có giá trị hai bên khác nhau rồi so từng ô với trang trận. Khi nguồn bỏ trống một bên, hãy giữ nguyên ô thiếu trong bản chép của mình.',
        'noi-du-lieu-tran' => 'Một bảng ghi mỗi trận một dòng, bảng kia có thể dành nhiều dòng cho các bàn thắng của chính trận ấy. Khi ghép bằng mã trận, bạn sẽ thấy tỷ số cuối lặp lại ở từng dòng sự kiện. Nếu cần tính tổng bàn của cả vòng, hãy quay về bảng chỉ có một dòng cho mỗi trận để tránh cộng trùng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s196_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s196_intro_added', 1);
        }
    }
});
