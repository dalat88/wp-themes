<?php
defined('ABSPATH') || exit;

function ncu_margin_cell(array $m): string
{
    $mw = array_filter(array_values((array) ($m['odds']['mw'] ?? array())), fn ($p) => is_numeric($p) && $p > 1);
    return '<td class="ncu-pricelist-margin ncu-pricelist-first">' . (count($mw) === 3 ? esc_html(number_format(ncu_mk_margin($mw), 1, ',', '')) . '%' : '—') . '</td>';
}

function ncu_price_row(array $m): string
{
    return '<tr><td class="ncu-pricelist-time">' . ncu_mk_when($m) . '</td><td class="ncu-pricelist-match">' . ncu_mk_teams($m, 20) . ncu_mk_chance($m) . '</td>'
        . ncu_mk_tds($m, 'mw') . ncu_margin_cell($m) . ncu_mk_tds($m, 'ah') . ncu_mk_tds($m, 'ou') . '</tr>';
}

function ncu_price_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu và khả năng theo giá</th><th class="ncu-pricelist-first" colspan="3">1X2</th><th class="ncu-pricelist-first" rowspan="2">Biên</th><th class="ncu-pricelist-first" colspan="3">Chấp</th><th class="ncu-pricelist-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="ncu-pricelist-first">1</th><th>X</th><th>2</th><th class="ncu-pricelist-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="ncu-pricelist-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

add_filter('ncu_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => ncu_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'ncu_price_row', '', 12);
    return ncu_mk_board($date, $rest, $group, ncu_mk_table(array(), ncu_price_head(), 'ncu_price_row', 'ncu-at-head', 12));
}, 10, 3);

const NCU_CHECKLIST = array(
    array('Pháp lý ghi ở đâu?', 'Tên pháp nhân, cơ quan cấp phép và số giấy phép phải tra lại được ở nguồn gốc.', 'tieu-chi-nha-cai-uy-tin'),
    array('Biên của bảng giá là bao nhiêu?', 'Cộng nghịch đảo các giá rồi trừ 100%. Số này tính được từ chính bảng giá.', 'bien-loi-nhuan'),
    array('Điều khoản rút tiền có rõ không?', 'Thời gian, phí, giấy tờ cần nộp và hạn mức phải có trước khi nạp.', 'tieu-chi-nha-cai-uy-tin'),
    array('Có dấu hiệu giả mạo không?', 'Tên miền lạ, nhân viên nhắn riêng, đòi đóng phí để rút là các dấu hiệu nên dừng lại.', 'dau-hieu-lua-dao'),
    array('Dữ liệu cá nhân đi đâu?', 'Trang phải nói rõ thu gì, giữ bao lâu và cách yêu cầu xóa.', 'chinh-sach-bao-mat'),
    array('Có công cụ tự giới hạn không?', 'Hạn mức nạp, tạm khóa và tự loại trừ là phần nên có.', 'choi-co-trach-nhiem'),
);

function ncu_checklist(): string
{
    $html = '';
    foreach (NCU_CHECKLIST as [$title, $text, $page]) {
        $html .= '<li><a href="' . esc_url(home_url('/' . $page . '/')) . '"><b>' . esc_html($title) . '</b><span>' . esc_html($text) . '</span></a></li>';
    }
    return '<ol class="ncu-crit">' . $html . '</ol>';
}

function ncu_topic(string $slug, string $title, int $limit = 4): string
{
    $category = get_category_by_slug($slug);
    $posts = $category ? get_posts(array('category' => $category->term_id, 'numberposts' => $limit)) : array();
    $html = implode('', array_map(fn ($p) => '<li><a href="' . esc_url(get_permalink($p)) . '">' . esc_html(get_the_title($p)) . '</a></li>', $posts));
    return $html === '' ? '' : ncu_card($title, '<ul class="ncu-topic">' . $html . '</ul>', get_category_link($category));
}
