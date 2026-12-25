<?php
defined('ABSPATH') || exit;

function s158_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S158_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s158_url('lot-region', array($id)), $id === $here);
    }
    return s158_tabs($tabs, 'Chọn miền');
}

function s158_draw_zone(): bool
{
    $now = (int) s158_time('G') * 60 + (int) s158_time('i');
    return $now >= 930 && $now <= 1130;
}

function s158_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s158_day_ok($tail) || $tail > s158_day() || $tail < s158_day(-365))) {
        return null;
    }
    [$name, $code] = S158_REGIONS[$region];
    $list = $tail !== '' ? s158_lot_day($region, $tail) : s158_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s158_problem($list, '') : array('html' => s158_day_nav(s158_view()['key'], $tail, -8, 0) . s158_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s158_section($code . ' ' . s158_weekday($draw['day']) . ' ' . s158_time('d/m/Y', s158_day_ts($draw['day'])), $i === 0 ? s158_live('draw', ($draw['state'] !== 'complete' ? '<p class="s158-pointer">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s158_ui_board($draw), s158_draw_zone(), $draw['day']) : s158_ui_board($draw), $tail === '' ? s158_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s158_region_tabs($region) . ($tail === '' ? s158_countdown(s158_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s158_day_nav(s158_view()['key'], $tail, -8, 0)) . s158_stamp($list) . s158_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s158_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s158_time('d/m/Y', s158_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s158_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s158_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s158_day_ok($tail) || $tail > s158_day() || $tail < s158_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s158_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s158_lot_day($region, $tail) : s158_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S158_REGIONS[$region];
        $html .= s158_section($code . ($draw ? ' ' . s158_weekday($draw['day']) . ' ' . s158_time('d/m', s158_day_ts($draw['day'])) : ''), $draw ? s158_ui_board($draw) : s158_none($list, 'Chưa có kết quả ' . $name . '.'), s158_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s158_day_nav(s158_view_key('lot-day'), $day, -8, 0) . s158_live('draws', s158_stamp(S158_Feed::get('lottery/live.json')) . $html, $tail === '' && s158_draw_zone()), 'index' => $any, 'ttl' => s158_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s158_time('d/m/Y', s158_day_ts($tail)), 'lead' => s158_weekday($tail) . ', đủ ba miền.') : array());
}

function s158_view_lot_province(array $args, string $tail): ?array
{
    $places = s158_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s158_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s158_section(S158_REGIONS[$region][0], '<div class="s158-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s158_state(S158_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S158_PLACES[$tail])) {
        return null;
    }
    $list = s158_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s158_place($tail)) + s158_problem($list, '') : null;
    }
    $stats = s158_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s158_section(s158_weekday($draw['day']) . ' ' . s158_time('d/m/Y', s158_day_ts($draw['day'])), s158_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s158_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s158_place($tail) . '.', 'html' => s158_stamp($list) . $html . s158_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s158_heat($stats['count'])), 'ttl' => 600);
}

function s158_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s158-frontrunners">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s158-two">' . '<div>' . s158_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s158_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s158_view_lot_stats(array $args, string $tail): ?array
{
    $region = (string) ($args['region'] ?? '');
    $tabs = '';
    if ($region === '') {
        $region = $tail === '' ? 'mb' : (array('mien-bac' => 'mb', 'mien-trung' => 'mt', 'mien-nam' => 'mn')[$tail] ?? '');
        if ($region === '') {
            return null;
        }
        $set = array();
        foreach (array('mb' => '', 'mt' => 'mien-trung', 'mn' => 'mien-nam') as $id => $slug) {
            $set[] = array(S158_REGIONS[$id][0], s158_view_link(s158_view()['key'] ?: s158_view_key('lot-stats'), $slug), $id === $region);
        }
        $tabs = s158_tabs($set, 'Chọn miền');
    } elseif ($tail !== '') {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('10', '30', '60', '100'), true) ? (int) $_GET['ky'] : 30;
    $s = s158_lot_stats($region, $many);
    if (!$s['draws']) {
        return array('html' => $tabs . s158_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s158-picked" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(10, 30, 60, 100))) . '</select></label><button type="submit" class="s158-button">Xem</button></form>';
    $tops = array();
    foreach (array_slice($s['tops'], 0, 20) as $t) {
        $tops[] = array(s158_time('d/m/Y', s158_day_ts($t['day'])), esc_html($t['name']), '<b>' . esc_html($t['number']) . '</b>', esc_html($t['tail']));
    }
    return array(
        'html' => $tabs . $pick . '<p class="s158-pointer">' . S158_REGIONS[$region][0] . ', ' . $s['draws'] . ' kỳ từ ' . s158_time('d/m/Y', s158_day_ts($s['from'])) . ' tới ' . s158_time('d/m/Y', s158_day_ts($s['to'])) . '. Tần suất quá khứ không làm thay đổi khả năng về ở kỳ sau.</p>' . s158_lot_summary($s) . s158_section('Tần suất 00 đến 99', s158_heat($s['count'])) . s158_section('Giải đặc biệt các kỳ', s158_table(array('Ngày', 'Đài', 'Giải đặc biệt', 'Hai số cuối'), $tops)),
        'ttl' => 900,
    ) + ($tail !== '' ? array('title' => get_the_title() . ' ' . S158_REGIONS[$region][0]) : array());
}

function s158_ticket_check(string $number, string $day, string $place): array
{
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s158_lot_day($region, $day)['items'] as $draw) {
            foreach ($draw['boards'] as $board) {
                if ($region === 'mb' ? $place !== 'mb' : $board['id'] !== $place) {
                    continue;
                }
                $won = array();
                foreach ($board['prizes'] as $key => $numbers) {
                    foreach ((array) $numbers as $n) {
                        $n = (string) $n;
                        if (preg_match('/^\d{2,6}$/', $n) && strlen($number) >= strlen($n) && str_ends_with($number, $n)) {
                            $won[] = array(S158_PRIZES[$key], $n);
                        }
                    }
                }
                $top = (string) (((array) ($board['prizes']['db'] ?? ''))[0] ?? '');
                $note = match (true) {
                    $region !== 'mb' || !preg_match('/^\d{5}$/', $top) => '',
                    $number === $top => 'Vé trùng đủ năm số của giải đặc biệt. Giải đặc biệt miền Bắc còn xét ký hiệu in trên vé: đúng ký hiệu trúng mới là giải đặc biệt, khác ký hiệu thì thuộc giải phụ. Nguồn không có ký hiệu trúng, hãy xem thông báo của công ty xổ số.',
                    substr($number, -2) === substr($top, -2) => 'Hai số cuối trùng với giải đặc biệt, vé có thể thuộc giải khuyến khích.',
                    default => '',
                };
                return array('draw' => $draw, 'board' => $board, 'won' => $won, 'note' => $note);
            }
        }
    }
    return array();
}

function s158_ticket_form(string $number = '', string $day = '', string $place = ''): string
{
    $html = '<option value="mb"' . ($place === 'mb' ? ' selected' : '') . '>Miền Bắc</option>';
    foreach (s158_lot_places() as $region => $set) {
        if ($region === 'mb') {
            continue;
        }
        $html .= '<optgroup label="' . esc_attr(S158_REGIONS[$region][0]) . '">';
        foreach ($set as $id => $p) {
            $html .= '<option value="' . esc_attr((string) $id) . '"' . ($place === $id ? ' selected' : '') . '>' . esc_html($p['name']) . '</option>';
        }
        $html .= '</optgroup>';
    }
    return '<form class="s158-ticket" method="get" action="' . esc_url(s158_url('lot-ticket')) . '"><label>Số trên vé<input type="text" name="ve" inputmode="numeric" pattern="\d{5,6}" minlength="5" maxlength="6" placeholder="5 hoặc 6 chữ số" value="' . esc_attr($number) . '" required></label><label>Đài<select name="dai">' . $html . '</select></label><label>Ngày quay<input type="date" name="ngay" min="' . s158_day(-60) . '" max="' . s158_day() . '" value="' . esc_attr($day ?: s158_day()) . '" required></label><button type="submit" class="s158-button">Dò vé</button></form>';
}

function s158_view_lot_ticket(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $read = fn (string $key) => isset($_GET[$key]) && is_string($_GET[$key]) ? trim(sanitize_text_field(wp_unslash($_GET[$key]))) : '';
    $number = $read('ve');
    $day = $read('ngay');
    $place = $read('dai');
    $html = '';
    if ($number !== '' || $day !== '') {
        if (!preg_match('/^\d{5,6}$/', $number) || !s158_day_ok($day) || ($place !== 'mb' && !isset(S158_PLACES[$place]))) {
            $html = s158_gap('Chưa dò được', 'Cần số vé 5 hoặc 6 chữ số, đài và ngày quay hợp lệ.');
        } elseif (strlen($number) !== ($place === 'mb' ? 5 : 6)) {
            $html = s158_gap('Số vé chưa khớp với đài', 'Vé miền Bắc có 5 chữ số, vé miền Trung và miền Nam có 6 chữ số. Bạn vừa nhập ' . strlen($number) . ' chữ số.');
        } else {
            $hit = s158_ticket_check($number, $day, $place);
            $where = ($place === 'mb' ? 'Miền Bắc' : s158_place($place)) . ' ngày ' . s158_time('d/m/Y', s158_day_ts($day));
            if (!$hit) {
                $html = s158_gap('Không có kỳ quay này', 'Nguồn không có kết quả ' . $where . '. Đài có thể không quay vào ngày đó hoặc chưa tới giờ quay.');
            } elseif ($hit['won']) {
                $html = '<div class="s158-result s158-result-won" role="status"><b>Vé ' . esc_html($number) . ' trùng ' . count($hit['won']) . ' giải</b><ul>' . implode('', array_map(fn ($w) => '<li>' . $w[0] . ': <strong>' . esc_html($w[1]) . '</strong></li>', $hit['won'])) . '</ul><p>' . ($hit['note'] !== '' ? esc_html($hit['note']) . ' ' : '') . 'Hãy đối chiếu lại với biên bản của công ty phát hành trước khi lĩnh thưởng.</p></div>' . s158_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            } else {
                $html = '<div class="s158-result" role="status"><b>' . ($hit['note'] !== '' ? 'Vé ' . esc_html($number) . ' có thể trúng giải khuyến khích' : ($hit['draw']['state'] === 'complete' ? 'Vé ' . esc_html($number) . ' chưa trùng giải nào' : 'Chưa trùng, đài đang quay')) . '</b><p>' . esc_html($where) . '. ' . ($hit['note'] !== '' ? 'Hai số cuối trùng với giải đặc biệt. Hãy đối chiếu thông báo của công ty xổ số trước khi lĩnh thưởng.' : 'Các giải phụ như giải khuyến khích chưa được tính ở đây.') . '</p></div>' . s158_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            }
        }
    }
    return array('html' => s158_ticket_form($number, $day, $place) . $html, 'ttl' => $number !== '' ? 30 : 600);
}
