<?php
defined('ABSPATH') || exit;

function s169_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S169_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s169_url('lot-region', array($id)), $id === $here);
    }
    return s169_tabs($tabs, 'Chọn miền');
}

function s169_draw_zone(): bool
{
    $now = (int) s169_time('G') * 60 + (int) s169_time('i');
    return $now >= 930 && $now <= 1130;
}

function s169_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s169_day_ok($tail) || $tail > s169_day() || $tail < s169_day(-365))) {
        return null;
    }
    [$name, $code] = S169_REGIONS[$region];
    $list = $tail !== '' ? s169_lot_day($region, $tail) : s169_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s169_problem($list, '') : array('html' => s169_day_nav(s169_view()['key'], $tail, -8, 0) . s169_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s169_section($code . ' ' . s169_weekday($draw['day']) . ' ' . s169_time('d/m/Y', s169_day_ts($draw['day'])), $i === 0 ? s169_live('draw', ($draw['state'] !== 'complete' ? '<p class="s169-helpline">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s169_ui_board($draw), s169_draw_zone(), $draw['day']) : s169_ui_board($draw), $tail === '' ? s169_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s169_region_tabs($region) . ($tail === '' ? s169_countdown(s169_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s169_day_nav(s169_view()['key'], $tail, -8, 0)) . s169_stamp($list) . s169_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s169_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s169_time('d/m/Y', s169_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s169_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s169_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s169_day_ok($tail) || $tail > s169_day() || $tail < s169_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s169_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s169_lot_day($region, $tail) : s169_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S169_REGIONS[$region];
        $html .= s169_section($code . ($draw ? ' ' . s169_weekday($draw['day']) . ' ' . s169_time('d/m', s169_day_ts($draw['day'])) : ''), $draw ? s169_ui_board($draw) : s169_none($list, 'Chưa có kết quả ' . $name . '.'), s169_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s169_day_nav(s169_view_key('lot-day'), $day, -8, 0) . s169_live('draws', s169_stamp(S169_Feed::get('lottery/live.json')) . $html, $tail === '' && s169_draw_zone()), 'index' => $any, 'ttl' => s169_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s169_time('d/m/Y', s169_day_ts($tail)), 'lead' => s169_weekday($tail) . ', đủ ba miền.') : array());
}

function s169_view_lot_province(array $args, string $tail): ?array
{
    $places = s169_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s169_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s169_section(S169_REGIONS[$region][0], '<div class="s169-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s169_state(S169_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S169_PLACES[$tail])) {
        return null;
    }
    $list = s169_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s169_place($tail)) + s169_problem($list, '') : null;
    }
    $stats = s169_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s169_section(s169_weekday($draw['day']) . ' ' . s169_time('d/m/Y', s169_day_ts($draw['day'])), s169_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s169_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s169_place($tail) . '.', 'html' => s169_stamp($list) . $html . s169_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s169_heat($stats['count'])), 'ttl' => 600);
}

function s169_ticket_check(string $number, string $day, string $place): array
{
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s169_lot_day($region, $day)['items'] as $draw) {
            foreach ($draw['boards'] as $board) {
                if ($region === 'mb' ? $place !== 'mb' : $board['id'] !== $place) {
                    continue;
                }
                $won = array();
                foreach ($board['prizes'] as $key => $numbers) {
                    foreach ((array) $numbers as $n) {
                        $n = (string) $n;
                        if (preg_match('/^\d{2,6}$/', $n) && strlen($number) >= strlen($n) && str_ends_with($number, $n)) {
                            $won[] = array(S169_PRIZES[$key], $n);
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

function s169_view_lot_ticket(array $args, string $tail): ?array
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
        if (!preg_match('/^\d{5,6}$/', $number) || !s169_day_ok($day) || ($place !== 'mb' && !isset(S169_PLACES[$place]))) {
            $html = s169_gap('Chưa dò được', 'Cần số vé 5 hoặc 6 chữ số, đài và ngày quay hợp lệ.');
        } elseif (strlen($number) !== ($place === 'mb' ? 5 : 6)) {
            $html = s169_gap('Số vé chưa khớp với đài', 'Vé miền Bắc có 5 chữ số, vé miền Trung và miền Nam có 6 chữ số. Bạn vừa nhập ' . strlen($number) . ' chữ số.');
        } else {
            $hit = s169_ticket_check($number, $day, $place);
            $where = ($place === 'mb' ? 'Miền Bắc' : s169_place($place)) . ' ngày ' . s169_time('d/m/Y', s169_day_ts($day));
            if (!$hit) {
                $html = s169_gap('Không có kỳ quay này', 'Nguồn không có kết quả ' . $where . '. Đài có thể không quay vào ngày đó hoặc chưa tới giờ quay.');
            } elseif ($hit['won']) {
                $html = '<div class="s169-result s169-result-won" role="status"><b>Vé ' . esc_html($number) . ' trùng ' . count($hit['won']) . ' giải</b><ul>' . implode('', array_map(fn ($w) => '<li>' . $w[0] . ': <strong>' . esc_html($w[1]) . '</strong></li>', $hit['won'])) . '</ul><p>' . ($hit['note'] !== '' ? esc_html($hit['note']) . ' ' : '') . 'Hãy đối chiếu lại với biên bản của công ty phát hành trước khi lĩnh thưởng.</p></div>' . s169_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            } else {
                $html = '<div class="s169-result" role="status"><b>' . ($hit['note'] !== '' ? 'Vé ' . esc_html($number) . ' có thể trúng giải khuyến khích' : ($hit['draw']['state'] === 'complete' ? 'Vé ' . esc_html($number) . ' chưa trùng giải nào' : 'Chưa trùng, đài đang quay')) . '</b><p>' . esc_html($where) . '. ' . ($hit['note'] !== '' ? 'Hai số cuối trùng với giải đặc biệt. Hãy đối chiếu thông báo của công ty xổ số trước khi lĩnh thưởng.' : 'Các giải phụ như giải khuyến khích chưa được tính ở đây.') . '</p></div>' . s169_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            }
        }
    }
    return array('html' => s169_ticket_form($number, $day, $place) . $html, 'ttl' => $number !== '' ? 30 : 600);
}

function s169_calendar_table(): string
{
    $rows = array();
    foreach (s169_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s169_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s169_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's169-week') : '';
}

function s169_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S169_REGIONS) as $region) {
        $cards[] = array(s169_region_next($region), S169_REGIONS[$region][0], s169_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s169_vl($game, 1)['next'], S169_VIETLOTT[$game][0], s169_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s169_time('c', $ts)) . '">' . s169_time('H:i', $ts) . '</time><small>' . esc_html(s169_day_label(s169_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s169-upcomings">' . $html . '</ol>';
}

function s169_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S169_VIETLOTT) as $game) {
        $p = s169_vl($game, 1)['plan'];
        $name = esc_html(S169_VIETLOTT[$game][0]);
        $url = s169_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s169_calendar_table();
    return array('html' => s169_section('Kỳ quay sắp tới', s169_next_draws(array_keys(S169_VIETLOTT))) . s169_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s169-helpline">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s169_state(S169_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s169_section('Vietlott', s169_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}
