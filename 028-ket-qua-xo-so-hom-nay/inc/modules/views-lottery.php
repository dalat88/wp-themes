<?php
defined('ABSPATH') || exit;

function s152_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S152_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s152_url('lot-region', array($id)), $id === $here);
    }
    return s152_tabs($tabs, 'Chọn miền');
}

function s152_draw_zone(): bool
{
    $now = (int) s152_time('G') * 60 + (int) s152_time('i');
    return $now >= 930 && $now <= 1130;
}

function s152_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s152_day_ok($tail) || $tail > s152_day() || $tail < s152_day(-365))) {
        return null;
    }
    [$name, $code] = S152_REGIONS[$region];
    $list = $tail !== '' ? s152_lot_day($region, $tail) : s152_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s152_problem($list, '') : array('html' => s152_day_nav(s152_view()['key'], $tail, -8, 0) . s152_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s152_section($code . ' ' . s152_weekday($draw['day']) . ' ' . s152_time('d/m/Y', s152_day_ts($draw['day'])), $i === 0 ? s152_live('draw', ($draw['state'] !== 'complete' ? '<p class="s152-notehint">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s152_ui_board($draw), s152_draw_zone(), $draw['day']) : s152_ui_board($draw), $tail === '' ? s152_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s152_region_tabs($region) . ($tail === '' ? s152_countdown(s152_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s152_day_nav(s152_view()['key'], $tail, -8, 0)) . s152_stamp($list) . s152_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s152_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s152_time('d/m/Y', s152_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s152_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s152_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s152_day_ok($tail) || $tail > s152_day() || $tail < s152_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s152_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s152_lot_day($region, $tail) : s152_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S152_REGIONS[$region];
        $html .= s152_section($code . ($draw ? ' ' . s152_weekday($draw['day']) . ' ' . s152_time('d/m', s152_day_ts($draw['day'])) : ''), $draw ? s152_ui_board($draw) : s152_none($list, 'Chưa có kết quả ' . $name . '.'), s152_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s152_day_nav(s152_view_key('lot-day'), $day, -8, 0) . s152_live('draws', s152_stamp(S152_Feed::get('lottery/live.json')) . $html, $tail === '' && s152_draw_zone()), 'index' => $any, 'ttl' => s152_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s152_time('d/m/Y', s152_day_ts($tail)), 'lead' => s152_weekday($tail) . ', đủ ba miền.') : array());
}

function s152_view_lot_province(array $args, string $tail): ?array
{
    $places = s152_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s152_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s152_section(S152_REGIONS[$region][0], '<div class="s152-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s152_state(S152_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S152_PLACES[$tail])) {
        return null;
    }
    $list = s152_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s152_place($tail)) + s152_problem($list, '') : null;
    }
    $stats = s152_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s152_section(s152_weekday($draw['day']) . ' ' . s152_time('d/m/Y', s152_day_ts($draw['day'])), s152_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s152_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s152_place($tail) . '.', 'html' => s152_stamp($list) . $html . s152_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s152_heat($stats['count'])), 'ttl' => 600);
}

function s152_ticket_check(string $number, string $day, string $place): array
{
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s152_lot_day($region, $day)['items'] as $draw) {
            foreach ($draw['boards'] as $board) {
                if ($region === 'mb' ? $place !== 'mb' : $board['id'] !== $place) {
                    continue;
                }
                $won = array();
                foreach ($board['prizes'] as $key => $numbers) {
                    foreach ((array) $numbers as $n) {
                        $n = (string) $n;
                        if (preg_match('/^\d{2,6}$/', $n) && strlen($number) >= strlen($n) && str_ends_with($number, $n)) {
                            $won[] = array(S152_PRIZES[$key], $n);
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

function s152_ticket_form(string $number = '', string $day = '', string $place = ''): string
{
    $html = '<option value="mb"' . ($place === 'mb' ? ' selected' : '') . '>Miền Bắc</option>';
    foreach (s152_lot_places() as $region => $set) {
        if ($region === 'mb') {
            continue;
        }
        $html .= '<optgroup label="' . esc_attr(S152_REGIONS[$region][0]) . '">';
        foreach ($set as $id => $p) {
            $html .= '<option value="' . esc_attr((string) $id) . '"' . ($place === $id ? ' selected' : '') . '>' . esc_html($p['name']) . '</option>';
        }
        $html .= '</optgroup>';
    }
    return '<form class="s152-ticket" method="get" action="' . esc_url(s152_url('lot-ticket')) . '"><label>Số trên vé<input type="text" name="ve" inputmode="numeric" pattern="\d{5,6}" minlength="5" maxlength="6" placeholder="5 hoặc 6 chữ số" value="' . esc_attr($number) . '" required></label><label>Đài<select name="dai">' . $html . '</select></label><label>Ngày quay<input type="date" name="ngay" min="' . s152_day(-60) . '" max="' . s152_day() . '" value="' . esc_attr($day ?: s152_day()) . '" required></label><button type="submit" class="s152-button">Dò vé</button></form>';
}

function s152_view_lot_ticket(array $args, string $tail): ?array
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
        if (!preg_match('/^\d{5,6}$/', $number) || !s152_day_ok($day) || ($place !== 'mb' && !isset(S152_PLACES[$place]))) {
            $html = s152_gap('Chưa dò được', 'Cần số vé 5 hoặc 6 chữ số, đài và ngày quay hợp lệ.');
        } elseif (strlen($number) !== ($place === 'mb' ? 5 : 6)) {
            $html = s152_gap('Số vé chưa khớp với đài', 'Vé miền Bắc có 5 chữ số, vé miền Trung và miền Nam có 6 chữ số. Bạn vừa nhập ' . strlen($number) . ' chữ số.');
        } else {
            $hit = s152_ticket_check($number, $day, $place);
            $where = ($place === 'mb' ? 'Miền Bắc' : s152_place($place)) . ' ngày ' . s152_time('d/m/Y', s152_day_ts($day));
            if (!$hit) {
                $html = s152_gap('Không có kỳ quay này', 'Nguồn không có kết quả ' . $where . '. Đài có thể không quay vào ngày đó hoặc chưa tới giờ quay.');
            } elseif ($hit['won']) {
                $html = '<div class="s152-result s152-result-won" role="status"><b>Vé ' . esc_html($number) . ' trùng ' . count($hit['won']) . ' giải</b><ul>' . implode('', array_map(fn ($w) => '<li>' . $w[0] . ': <strong>' . esc_html($w[1]) . '</strong></li>', $hit['won'])) . '</ul><p>' . ($hit['note'] !== '' ? esc_html($hit['note']) . ' ' : '') . 'Hãy đối chiếu lại với biên bản của công ty phát hành trước khi lĩnh thưởng.</p></div>' . s152_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            } else {
                $html = '<div class="s152-result" role="status"><b>' . ($hit['note'] !== '' ? 'Vé ' . esc_html($number) . ' có thể trúng giải khuyến khích' : ($hit['draw']['state'] === 'complete' ? 'Vé ' . esc_html($number) . ' chưa trùng giải nào' : 'Chưa trùng, đài đang quay')) . '</b><p>' . esc_html($where) . '. ' . ($hit['note'] !== '' ? 'Hai số cuối trùng với giải đặc biệt. Hãy đối chiếu thông báo của công ty xổ số trước khi lĩnh thưởng.' : 'Các giải phụ như giải khuyến khích chưa được tính ở đây.') . '</p></div>' . s152_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            }
        }
    }
    return array('html' => s152_ticket_form($number, $day, $place) . $html, 'ttl' => $number !== '' ? 30 : 600);
}

function s152_calendar_table(): string
{
    $rows = array();
    foreach (s152_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s152_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s152_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's152-week') : '';
}

function s152_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S152_REGIONS) as $region) {
        $cards[] = array(s152_region_next($region), S152_REGIONS[$region][0], s152_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s152_vl($game, 1)['next'], S152_VIETLOTT[$game][0], s152_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s152_time('c', $ts)) . '">' . s152_time('H:i', $ts) . '</time><small>' . esc_html(s152_day_label(s152_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s152-futures">' . $html . '</ol>';
}

function s152_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S152_VIETLOTT) as $game) {
        $p = s152_vl($game, 1)['plan'];
        $name = esc_html(S152_VIETLOTT[$game][0]);
        $url = s152_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s152_calendar_table();
    return array('html' => s152_section('Kỳ quay sắp tới', s152_next_draws(array_keys(S152_VIETLOTT))) . s152_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s152-notehint">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s152_state(S152_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s152_section('Vietlott', s152_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}

function s152_view_vl_list(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    S152_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S152_VIETLOTT)));
    foreach (array_keys(S152_VIETLOTT) as $game) {
        $list = s152_vl($game, 1);
        $html .= s152_section(S152_VIETLOTT[$game][0], $list['items'] ? s152_ui_draw($game, $list['items'][0]) : s152_state($list, 'Nguồn chưa có kết quả.'), s152_url('vl-game', array($game)), 'Các kỳ');
    }
    return array('html' => s152_live('vietlott', $html), 'ttl' => 60);
}
