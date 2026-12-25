<?php
defined('ABSPATH') || exit;

function s158_ui_post(array $p): string
{
    return '<article class="s158-stop"><time datetime="' . esc_attr(s158_time('c', $p['ts'])) . '">' . esc_html(s158_time('d/m', $p['ts'])) . '</time><div><a class="s158-stop-cat" href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3></div></article>';
}

function s158_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s158-folio-head">' . s158_crumbs() . '<h1 class="s158-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s158-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s158_track(array $board, array $count = array()): string
{
    $sets = s158_lot_heads($board);
    $sum = array('head' => array_fill(0, 10, 0), 'end' => array_fill(0, 10, 0));
    foreach ($count as $n => $k) {
        $n = sprintf('%02d', $n);
        $sum['head'][(int) $n[0]] += $k;
        $sum['end'][(int) $n[1]] += $k;
    }
    $top = max(1, max($sum['head']), max($sum['end']));
    $html = '';
    for ($i = 0; $i < 10; $i++) {
        $side = array();
        foreach (array('head' => 'đầu', 'end' => 'đuôi') as $key => $word) {
            $pairs = '';
            foreach ($sets[$key][$i] as [$d, $first]) {
                $pair = $key === 'head' ? $i . $d : $d . $i;
                $pairs .= '<li' . ($first ? ' class="s158-pair-top"' : '') . ' data-pair="' . $pair . '">' . $pair . '</li>';
            }
            $side[$key] = '<td class="s158-track-' . $key . '"><div>' . ($pairs !== '' ? '<ul class="s158-pairs">' . $pairs . '</ul>' : '<span class="s158-track-none">' . $word . ' câm</span>') . ($count ? '<span class="s158-load"><meter min="0" max="' . $top . '" value="' . $sum[$key][$i] . '">' . $sum[$key][$i] . '</meter><b>' . $sum[$key][$i] . '</b></span>' : '') . '</div></td>';
        }
        $html .= '<tr>' . $side['head'] . '<th scope="row"><span>' . $i . '</span></th>' . $side['end'] . '</tr>';
    }
    return '<table class="s158-track"><thead><tr><th scope="col">Đầu</th><th scope="col"><span class="s158-sr">Chữ số</span></th><th scope="col">Đuôi</th></tr></thead><tbody>' . $html . '</tbody></table>';
}

function s158_values(array $board, string $key, int $many, int $digits): string
{
    $html = '';
    for ($i = 0; $i < $many; $i++) {
        $n = (string) ($board['prizes'][$key][$i] ?? '');
        $html .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s158-hold" aria-label="Chưa quay">' . str_repeat('-', $digits) . '</span>';
    }
    return $html;
}

function s158_balance(array $draw, bool $flat = false): string
{
    $north = $draw['region'] === 'mb';
    $n = count($draw['boards']);
    $mid = !$flat && ($n === 2 || $n === 4) ? intdiv($n, 2) : 0;
    $cols = $n + ($mid ? 1 : 0);
    $head = $rows = '';
    foreach ($draw['boards'] as $i => $b) {
        $head .= ($mid && $i === $mid ? '<th scope="col" class="s158-balance-mid"><span class="s158-sr">Giải</span></th>' : '') . '<th scope="col">' . s158_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</th>';
    }
    foreach (S158_SIZES[$north ? 'mb' : 'mn'] as $key => [$many, $digits]) {
        $name = $key === 'db' ? 'Đặc biệt' : mb_convert_case(str_replace('Giải ', '', S158_PRIZES[$key]), MB_CASE_TITLE);
        $cells = '';
        foreach ($draw['boards'] as $i => $b) {
            $cells .= ($mid && $i === $mid ? '<th scope="row" class="s158-balance-mid"><span>' . $name . '</span></th>' : '') . '<td><div class="s158-balance-set' . ($north ? ' s158-balance-by-' . $many : '') . '">' . s158_values($b, $key, $many, $digits) . '</div></td>';
        }
        $rows .= ($mid ? '' : '<tr class="s158-balance-name"><th scope="rowgroup" colspan="' . $cols . '"><span>' . $name . '</span></th></tr>') . '<tr class="s158-balance-' . $key . '">' . $cells . '</tr>';
    }
    return '<table class="s158-balance s158-balance-x' . $n . '"><thead><tr>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table>';
}

function s158_ui_board(array $draw): string
{
    static $first = true;
    $tracks = '';
    foreach ($draw['boards'] as $b) {
        $tracks .= '<div><h3>' . esc_html($b['name']) . '</h3>' . s158_track($b) . '</div>';
    }
    $open = $first ? ' open' : '';
    $first = false;
    return s158_balance($draw) . '<details class="s158-sides"' . $open . '><summary>Chia đầu đuôi</summary><div class="s158-sides-in">' . $tracks . '</div></details>';
}

function s158_heat(array $count, string $word = 'lần'): string
{
    $low = min($count);
    $high = max($count);
    $html = '';
    foreach ($count as $n => $k) {
        $n = sprintf('%02d', $n);
        $x = 400 + ((int) $n[1] - (int) $n[0]) * 39;
        $y = 41 + ((int) $n[0] + (int) $n[1]) * 39;
        $side = $n[0] === $n[1] ? 'mid' : ($n[1] < $n[0] ? 'left' : 'right');
        $html .= '<g class="s158-gem-' . $side . ' s158-tone-' . ($high > $low ? (int) round(5 * ($k - $low) / ($high - $low)) : 0) . '"><title>' . $n . ': ' . (int) $k . ' ' . esc_html($word) . '</title><path d="M' . $x . ' ' . ($y - 37) . 'l37 37-37 37-37-37z"/><text x="' . $x . '" y="' . ($y + 4) . '" text-anchor="middle">' . $n . '</text><text class="s158-gem-count" x="' . $x . '" y="' . ($y + 21) . '" text-anchor="middle">' . (int) $k . '</text></g>';
    }
    return '<svg class="s158-gem" viewBox="0 0 800 784" role="img" aria-label="' . esc_attr('Bảng 00 đến 99 xoay chéo, số kép nằm trên trục giữa, hai số lộn đối nhau qua trục. Ít nhất ' . $low . ', nhiều nhất ' . $high . ' ' . $word) . '">' . $html . '</svg>';
}

function s158_weights(array $set, string $unit): string
{
    $html = '';
    foreach (array_slice($set, 0, 8, true) as $n => $k) {
        $html .= '<li><b>' . sprintf('%02d', $n) . '</b> ' . (int) $k . ' ' . $unit . '</li>';
    }
    return '<ol class="s158-weights">' . $html . '</ol>';
}

add_action('s158_content_imported', static function () {
    $copy = array(
        'khai-niem-loto' => 'Khi đọc một dãy từ trái sang phải, bạn có thể nghĩ chữ số đầu tiên của dãy cũng là đầu của cặp loto. Hãy thử che tất cả trừ hai chữ số cuối. Chữ số bên trái của phần còn lại mới quyết định hàng ở cột Đầu. Đây là chỗ nên bắt đầu nếu tên gọi trên bảng khiến bạn lẫn giữa cả dãy và một cặp.',
        'bang-dau-duoi' => 'Một cặp xuất hiện bên trái hàng này và bên phải hàng khác có bị đếm hai lần không? Thử lần ngược từ hai ô về cùng một dãy giải. Khi đổi hướng sắp xếp, vị trí thay đổi theo chữ số bạn chọn làm mốc. Mục này dành cho cách đọc từng phía và kiểm tra các cặp lặp trong cùng một kỳ.',
        'loto-gan' => 'Muốn kiểm tra một khoảng vắng, hãy tìm kỳ gần nhất có cặp đang xét rồi đếm các kỳ đã có kết quả sau đó. Ngày đài nghỉ không tự tạo thêm một kỳ. Nếu giữa khoảng ấy có ngày thiếu bảng, hãy đánh dấu riêng phần chưa kiểm tra được. Khoảng vắng chỉ kể lại những gì đã ghi nhận trong dữ liệu cũ.',
        'nhom-loto' => 'Có thể chia cùng một danh sách theo hàng chục, theo hàng đơn vị hoặc tách riêng những cặp có hai chữ số giống nhau. Trước khi cộng số lượng của hai nhóm, hãy thử tìm một cặp có mặt ở cả hai nơi. Nếu có, bạn cần quyết định mình đang đếm số lần xuất hiện hay số cặp khác nhau trong danh sách.',
        'tan-suat-loto' => 'Con số bên cạnh một cặp chỉ có nghĩa khi bạn biết nó được đếm trong bao nhiêu kỳ và ở miền nào. Muốn so hai lần xem, ghi lại ngày bắt đầu và ngày kết thúc của mỗi bảng. Một khoảng cố định 30 kỳ có thể vừa thêm kết quả mới nhất vừa bỏ kỳ cũ nhất, khiến tổng thay đổi theo cả hai hướng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s158_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s158_intro_added', 1);
        }
    }
});
