<?php
defined('ABSPATH') || exit;

function s156_ui_post(array $p): string
{
    return '<article class="s156-file"><a href="' . esc_url($p['url']) . '"><svg width="22" height="26" viewBox="0 0 22 26" aria-hidden="true"><path d="M2 1h12l6 6v18H2z"/><path d="M14 1v6h6M6 12h10M6 16h10M6 20h6"/></svg><strong>' . esc_html($p['title']) . '</strong><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s156_time('c', $p['ts'])) . '">' . esc_html(s156_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s156_window(string $id, string $title, string $html, string $status = '', string $class = ''): string
{
    return '<section class="s156-win' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" id="win-' . esc_attr($id) . '" data-win aria-labelledby="win-' . esc_attr($id) . '-name"><header class="s156-win-bar" data-grip><h2 id="win-' . esc_attr($id) . '-name">' . esc_html($title) . '</h2><button type="button" data-fold aria-expanded="true" aria-label="' . esc_attr('Thu gọn cửa sổ ' . $title) . '"><svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><path d="M2 10h10"/></svg></button><button type="button" data-grow aria-pressed="false" aria-label="' . esc_attr('Phóng to cửa sổ ' . $title) . '"><svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true"><path d="M2 2h10v10H2z"/></svg></button></header><div class="s156-win-body">' . $html . '</div>' . ($status !== '' ? '<footer class="s156-win-foot">' . $status . '</footer>' : '') . '</section>';
}

function s156_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s156-folio-head"><div class="s156-address">' . s156_crumbs() . '</div><h1 class="s156-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s156-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s156_cell(array $board, string $key, int $i, int $digits): string
{
    $n = (string) ($board['prizes'][$key][$i] ?? '');
    return preg_match('/^\d+$/', $n) ? '<td data-number="' . esc_attr($n) . '">' . esc_html($n) . '</td>' : '<td class="s156-pending" aria-label="Chưa quay">' . str_repeat('#', $digits) . '</td>';
}

function s156_ui_board(array $draw): string
{
    $north = $draw['region'] === 'mb';
    $names = array('db' => 'ĐB', 'g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba', 'g4' => 'Tư', 'g5' => 'Năm', 'g6' => 'Sáu', 'g7' => 'Bảy', 'g8' => 'Tám');
    $sizes = S156_SIZES[$north ? 'mb' : 'mn'];
    $cols = $north ? 4 : count($draw['boards']);
    $single = !$north && $cols === 1;
    $letters = '';
    for ($i = 0; $i <= $cols; $i++) {
        $letters .= '<th>' . chr(65 + $i) . '</th>';
    }
    $head = '<th scope="col">Giải</th>';
    foreach ($draw['boards'] as $b) {
        $head .= '<th scope="col"' . ($north ? ' colspan="4"' : '') . '>' . s156_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</th>';
    }
    $rows = '';
    $line = 2;
    foreach ($north ? array_keys($sizes) : array_reverse(array_keys($sizes)) as $key) {
        [$many, $digits] = $sizes[$key];
        $deep = $north ? (int) ceil($many / 4) : $many;
        for ($r = 0; $r < $deep; $r++) {
            $rows .= '<tr class="s156-lattice-' . $key . '"><td class="s156-lattice-no">' . $line++ . '</td>' . ($r === 0 ? '<th scope="rowgroup" rowspan="' . $deep . '">' . $names[$key] . '</th>' : '');
            if ($north) {
                $span = array(1 => 4, 2 => 2)[$many] ?? 1;
                $here = min(4, $many - $r * 4);
                for ($i = 0; $i < $here; $i++) {
                    $cell = s156_cell($draw['boards'][0], $key, $r * 4 + $i, $digits);
                    $rows .= $span > 1 ? str_replace('<td', '<td colspan="' . $span . '"', $cell) : $cell;
                }
                $rows .= $span === 1 ? str_repeat('<td class="s156-lattice-blank"></td>', 4 - $here) : '';
            } else {
                foreach ($draw['boards'] as $b) {
                    $rows .= s156_cell($b, $key, $r, $digits);
                }
            }
            $rows .= '</tr>';
        }
    }
    return '<table class="s156-lattice s156-lattice-x' . $cols . ($single ? ' s156-lattice-solo' : '') . '"><thead><tr class="s156-lattice-letters" aria-hidden="true"><th></th>' . $letters . '</tr><tr class="s156-lattice-names"><td class="s156-lattice-no">1</td>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table>';
}

function s156_heat(array $count, string $word = 'lần'): string
{
    $max = max(1, max($count ?: array(1)));
    $head = $rows = '';
    for ($i = 0; $i < 10; $i++) {
        $head .= '<th scope="col">' . $i . '</th>';
        $cells = '';
        for ($j = 0; $j < 10; $j++) {
            $k = (int) ($count[$i . $j] ?? 0);
            $cells .= '<td class="s156-tone-' . (int) ceil(5 * $k / $max) . '"><b>' . $i . $j . '</b>' . $k . '<span class="s156-sr"> ' . esc_html($word) . '</span></td>';
        }
        $rows .= '<tr><th scope="row">' . $i . '</th>' . $cells . '</tr>';
    }
    return '<table class="s156-tones"><thead><tr><th><span class="s156-sr">Đầu</span></th>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table>';
}

function s156_ui_draw(string $game, array $draw): string
{
    return '<div class="s156-slot"><p class="s156-slot-ky"><b>#' . esc_html($draw['ky']) . '</b> <time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s156_day_label($draw['day'])) . '</time></p>' . ($draw['numbers'] ? s156_balls($draw['numbers'], $draw['special']) : s156_sets($draw['sets'])) . ($draw['jackpots'] ? '<p class="s156-slot-money">Jackpot ' . implode(' và ', array_map(fn ($j) => '<b>' . esc_html(s156_money($j)) . '</b>', $draw['jackpots'])) . '</p>' : '') . s156_pot_note($draw) . '</div>';
}

function s156_region_window(string $region): string
{
    [$name, $code] = S156_REGIONS[$region];
    $list = s156_lot_history($region, 1);
    $draw = $list['items'][0] ?? null;
    if (!$draw) {
        return s156_window($region, $name, s156_state($list, 'Chưa mở được bảng ' . $name . '.'));
    }
    $got = 0;
    $all = count($draw['boards']) * array_sum(array_column(S156_SIZES[$region === 'mb' ? 'mb' : 'mn'], 0));
    foreach ($draw['boards'] as $b) {
        $got += count(array_filter(array_merge(...array_values(array_map(fn ($v) => array_map('strval', (array) $v), $b['prizes'] ?: array(array())))), fn ($n) => preg_match('/^\d+$/', $n)));
    }
    $note = '<p class="s156-sheetbar"><b>' . $code . ' ' . s156_time('d-m', s156_day_ts($draw['day'])) . '</b><span>' . ($got < $all ? 'Đang quay, ' : 'Đủ ') . $got . '/' . $all . ' ô số</span></p>';
    return s156_window($region, $name . ', ' . mb_strtolower(s156_day_label($draw['day'])), s156_live('sheet-' . $region, s156_ui_board($draw) . $note, s156_draw_zone(), $draw['day']), '<a href="' . esc_url(s156_url('lot-region', array($region))) . '">Mở bảy ngày gần đây</a>', 's156-win-' . $region);
}

add_action('s156_content_imported', static function () {
    $copy = array(
        'xem-quay-truc-tuyen' => 'Khi cả nhà cùng chờ một dãy cuối, người nhìn đồng hồ có thể báo đã qua giờ còn người nhìn bảng lại thấy ô trống. Hãy đọc thời gian cập nhật của đúng bảng đang mở. Chủ đề này dành cho cách nhận ra phần kết quả vừa về và phần vẫn còn thiếu trong lúc bạn theo dõi buổi quay.',
        'mua-ve-qua-mang' => 'Một trang hiện kết quả nhanh chưa cho biết ai là người đứng sau lời mời bán vé mà bạn nhận được. Khi đọc một thông báo mua vé qua mạng, hãy tách tên đơn vị phát hành khỏi tên tài khoản đang nhắn tin. Cửa Sổ Số chỉ hỗ trợ tra cứu, không nhận tiền mua vé hoặc giữ vé thay bạn.',
        'an-toan-tren-mang' => 'Nếu cần nhờ người khác kiểm tra một dãy số, hãy nhìn lại thanh địa chỉ và phần nền trước khi chụp màn hình. Một cửa sổ nhỏ nằm phía sau bảng chính có thể vẫn để lộ số bạn vừa nhập. Đây là nơi tìm hiểu cách chia sẻ kết quả chung mà vẫn giữ riêng thông tin của người cầm vé.',
        'cong-cu-truc-tuyen' => 'Bạn muốn để hai bảng cạnh nhau hay chỉ cần một ô thật lớn để đọc rõ dãy số? Mỗi thao tác kéo, thu gọn và phóng to giải quyết một việc khác nhau. Khi màn hình điện thoại quá hẹp, mở riêng trang của miền cần xem thường thuận tiện hơn cố giữ cả ba bảng trong cùng một khung hình.',
        'hieu-ket-qua-mang' => 'Một bảng có đủ dãy nhưng thiếu ngày quay vẫn rất khó dùng để đối chiếu. Hãy tìm bản có cả tên đài, tên giải và ngày trước khi so từng chữ số. Nếu hai ảnh cùng kỳ còn khác nhau, ghi vị trí ô lệch và tìm công bố của đơn vị phát hành để kiểm tra lại dãy đó.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s156_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s156_intro_added', 1);
        }
    }
});
