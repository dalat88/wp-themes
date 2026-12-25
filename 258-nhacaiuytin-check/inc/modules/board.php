<?php
defined('ABSPATH') || exit;

function ncc_best_source_cell(array $m): string
{
    $margins = array();
    foreach ($m['src'] as $book => $s) {
        if (!empty($s['mw'][0])) {
            $margins[$book] = ncc_mk_margin($s['mw'][0]);
        }
    }
    asort($margins);
    $book = array_key_first($margins);
    return '<td class="ncc-trading-first">' . ($book === null ? '—' : '<span class="ncc-lowest"><b>' . esc_html((string) $book) . '</b>' . esc_html(number_format($margins[$book], 1, ',', '')) . '%</span>') . '</td>';
}

function ncc_tool_row(array $m): string
{
    return '<tr><td class="ncc-trading-time">' . ncc_mk_when($m) . '</td><td class="ncc-trading-match">' . ncc_mk_teams($m, 20) . '</td>'
        . ncc_mk_tds($m, 'mw') . ncc_best_source_cell($m) . ncc_mk_tds($m, 'ah') . ncc_mk_tds($m, 'ou') . '</tr>';
}

function ncc_tool_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu</th><th class="ncc-trading-first" colspan="3">1X2</th><th class="ncc-trading-first" rowspan="2" title="Nguồn có biên 1X2 thấp nhất">Biên</th><th class="ncc-trading-first" colspan="3">Chấp</th><th class="ncc-trading-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="ncc-trading-first">1</th><th>X</th><th>2</th><th class="ncc-trading-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="ncc-trading-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

function ncc_tool_table(array $rows, string $head, string $row, string $class, int $cols): string
{
    return str_replace('<col span="10">', '<col span="3"><col class="ncc-trading-lowest"><col span="6">', ncc_mk_table($rows, $head, $row, $class, $cols));
}

add_filter('ncc_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => ncc_tool_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'ncc_tool_row', '', 12);
    return ncc_mk_board($date, $rest, $group, ncc_tool_table(array(), ncc_tool_head(), 'ncc_tool_row', 'ncc-by-head', 12));
}, 10, 3);

const NCC_QUESTIONS = array(
    array('Trang có ghi tên pháp nhân và số giấy phép không?', 'Xem chân trang, phần giới thiệu hoặc điều khoản.'),
    array('Tra số giấy phép ở trang của cơ quan cấp có ra đúng tên không?', 'Tự gõ địa chỉ cơ quan cấp, đừng bấm vào huy hiệu.'),
    array('Tên miền có đúng từng chữ với nơi bạn từng biết không?', 'So từng ký tự, chú ý chữ o và số 0, chữ l và số 1.'),
    array('Quy định rút tiền có ghi thời gian, phí và giấy tờ không?', 'Phải đọc được trước khi nạp, không cần hỏi nhân viên.'),
    array('Điều kiện khuyến mãi có ghi số vòng cược bằng con số không?', 'Tìm chữ "vòng cược" trong phần điều khoản.'),
    array('Hỗ trợ trả lời bằng văn bản câu hỏi về phí rút không?', 'Gửi một câu hỏi và giữ lại câu trả lời.'),
    array('Trang có nói thu dữ liệu gì và cách yêu cầu xóa không?', 'Xem chính sách bảo mật.'),
    array('Có hạn mức nạp, tạm khóa và tự loại trừ không?', 'Xem phần cài đặt tài khoản hoặc chơi có trách nhiệm.'),
    array('Không ai hỏi bạn mã OTP hay mật khẩu?', 'Nhân viên thật không cần hai thứ này.'),
    array('Không ai đòi nạp thêm để được rút tiền?', 'Đây là dấu hiệu nên dừng lại ngay.'),
);

function ncc_check_form(): string
{
    $html = '';
    foreach (NCC_QUESTIONS as $i => [$question, $hint]) {
        $answers = '';
        foreach (array('yes' => 'Có', 'no' => 'Không', 'unsure' => 'Chưa rõ') as $value => $label) {
            $answers .= '<label><input type="radio" name="q' . $i . '" value="' . $value . '"><span>' . $label . '</span></label>';
        }
        $html .= '<li><fieldset><legend>' . esc_html($question) . '</legend><p>' . esc_html($hint) . '</p><div class="ncc-answers">' . $answers . '</div></fieldset></li>';
    }
    return '<form class="ncc-check" data-check><ol>' . $html . '</ol>'
        . '<div class="ncc-check-sum" role="status"><p><b data-check-done>0</b>/' . count(NCC_QUESTIONS) . ' câu đã trả lời</p><p data-check-say>Trả lời từng câu. Mọi câu trả lời chỉ nằm trên máy của bạn.</p><button type="reset" class="ncc-control ncc-by-ghost">Làm lại</button></div></form>';
}

function ncc_margin_form(?array $m): string
{
    $mw = array_values((array) ($m['odds']['mw'] ?? array())) ?: array(2.1, 3.4, 3.6);
    $inputs = $cells = '';
    foreach (array('Chủ thắng', 'Hòa', 'Khách thắng') as $i => $label) {
        $inputs .= '<label><span>' . $label . '</span><input type="number" inputmode="decimal" min="1.01" max="500" step="0.01" value="' . esc_attr((string) $mw[$i]) . '"></label>';
        $cells .= '<li><span>' . $label . '</span><b data-margin-chance></b></li>';
    }
    return '<form class="ncc-margin" data-margin><div class="ncc-margin-within">' . $inputs . '</div><p class="ncc-margin-out"><span>Biên của bộ giá</span><b data-margin-total></b></p><ul>' . $cells . '</ul>'
        . '<p class="ncc-trading-note">' . ($m ? 'Số điền sẵn là giá giữa các nguồn của trận ' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '. ' : '') . 'Phần trăm đã bỏ biên, chỉ để tham khảo.</p></form>';
}

add_action('wp_enqueue_scripts', function () {
    if (is_front_page()) {
        wp_enqueue_script('ncc-check', ncc_asset_url('js/check.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    }
});
