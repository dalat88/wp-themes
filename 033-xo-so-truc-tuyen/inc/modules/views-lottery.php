<?php
defined('ABSPATH') || exit;

function s156_region_tabs(string $here): string
{
    $tabs = array();
    foreach (S156_REGIONS as $id => [$name]) {
        $tabs[] = array($name, s156_url('lot-region', array($id)), $id === $here);
    }
    return s156_tabs($tabs, 'Chọn miền');
}

function s156_draw_zone(): bool
{
    $now = (int) s156_time('G') * 60 + (int) s156_time('i');
    return $now >= 930 && $now <= 1130;
}

function s156_view_lot_region(array $args, string $tail): ?array
{
    $region = (string) $args['region'];
    if ($tail !== '' && (!s156_day_ok($tail) || $tail > s156_day() || $tail < s156_day(-365))) {
        return null;
    }
    [$name, $code] = S156_REGIONS[$region];
    $list = $tail !== '' ? s156_lot_day($region, $tail) : s156_lot_history($region, 7);
    if ($tail !== '' && !$list['items']) {
        return $list['state'] === 'error' ? s156_problem($list, '') : array('html' => s156_day_nav(s156_view()['key'], $tail, -8, 0) . s156_state($list, 'Không có kết quả ' . $name . ' cho ngày này.'), 'index' => false);
    }
    $html = '';
    foreach ($list['items'] as $i => $draw) {
        $html .= s156_section($code . ' ' . s156_weekday($draw['day']) . ' ' . s156_time('d/m/Y', s156_day_ts($draw['day'])), $i === 0 ? s156_live('draw', ($draw['state'] !== 'complete' ? '<p class="s156-clue">Đang quay, kết quả hiện dần theo từng giải.</p>' : '') . s156_ui_board($draw), s156_draw_zone(), $draw['day']) : s156_ui_board($draw), $tail === '' ? s156_url('lot-region', array($region, $draw['day'])) : '', 'Trang riêng');
    }
    return array(
        'html' => s156_region_tabs($region) . ($tail === '' ? s156_countdown(s156_region_next($region), 'Kỳ ' . $name . ' kế tiếp') : s156_day_nav(s156_view()['key'], $tail, -8, 0)) . s156_stamp($list) . s156_state($list, 'Nguồn chưa có kết quả ' . $name . '.') . $html,
        'index' => (bool) $list['items'], 'ttl' => s156_draw_zone() ? 20 : 300,
    ) + ($tail !== '' ? array('title' => $code . ' ' . s156_time('d/m/Y', s156_day_ts($tail)) . ', kết quả xổ số ' . $name, 'lead' => s156_weekday($tail) . ', đài ' . implode(', ', array_column($list['items'][0]['boards'], 'name')) . '.') : array());
}

function s156_view_lot_day(array $args, string $tail): ?array
{
    if ($tail !== '' && (!s156_day_ok($tail) || $tail > s156_day() || $tail < s156_day(-365))) {
        return null;
    }
    $html = '';
    $any = false;
    $day = $tail ?: s156_day();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $list = $tail !== '' ? s156_lot_day($region, $tail) : s156_lot_history($region, 1);
        $draw = $list['items'][0] ?? null;
        $any = $any || $draw;
        [$name, $code] = S156_REGIONS[$region];
        $html .= s156_section($code . ($draw ? ' ' . s156_weekday($draw['day']) . ' ' . s156_time('d/m', s156_day_ts($draw['day'])) : ''), $draw ? s156_ui_board($draw) : s156_none($list, 'Chưa có kết quả ' . $name . '.'), s156_url('lot-region', array($region)), 'Các kỳ ' . $name);
    }
    return array('html' => s156_day_nav(s156_view_key('lot-day'), $day, -8, 0) . s156_live('draws', s156_stamp(S156_Feed::get('lottery/live.json')) . $html, $tail === '' && s156_draw_zone()), 'index' => $any, 'ttl' => s156_draw_zone() ? 20 : 300)
        + ($tail !== '' ? array('title' => 'Kết quả xổ số ' . s156_time('d/m/Y', s156_day_ts($tail)), 'lead' => s156_weekday($tail) . ', đủ ba miền.') : array());
}

function s156_view_lot_province(array $args, string $tail): ?array
{
    $places = s156_lot_places();
    if ($tail === '') {
        $html = '';
        foreach ($places as $region => $set) {
            $links = '';
            foreach ($set as $id => $p) {
                $links .= '<a href="' . esc_url(s156_lot_place_url((string) $id)) . '"><b>' . esc_html($p['name']) . '</b><small>' . esc_html(implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), array_unique($p['days'])))) . '</small></a>';
            }
            $html .= s156_section(S156_REGIONS[$region][0], '<div class="s156-places">' . $links . '</div>');
        }
        return array('html' => $html !== '' ? $html : s156_state(S156_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'), 'ttl' => 3600);
    }
    if (!isset(S156_PLACES[$tail])) {
        return null;
    }
    $list = s156_lot_province($tail, 10);
    if (!$list['items']) {
        return $list['state'] === 'error' ? array('title' => s156_place($tail)) + s156_problem($list, '') : null;
    }
    $stats = s156_lot_stats('', 30, $tail);
    $html = '';
    foreach (array_slice($list['items'], 0, 5) as $draw) {
        $html .= s156_section(s156_weekday($draw['day']) . ' ' . s156_time('d/m/Y', s156_day_ts($draw['day'])), s156_ui_board($draw));
    }
    return array('title' => 'Xổ số ' . s156_place($tail), 'lead' => 'Năm kỳ gần nhất và tần suất hai số cuối của đài ' . s156_place($tail) . '.', 'html' => s156_stamp($list) . $html . s156_section('Hai số cuối trong ' . $stats['draws'] . ' kỳ', s156_heat($stats['count'])), 'ttl' => 600);
}

function s156_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s156-scorers">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s156-two">' . '<div>' . s156_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s156_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s156_view_lot_stats(array $args, string $tail): ?array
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
            $set[] = array(S156_REGIONS[$id][0], s156_view_link(s156_view()['key'] ?: s156_view_key('lot-stats'), $slug), $id === $region);
        }
        $tabs = s156_tabs($set, 'Chọn miền');
    } elseif ($tail !== '') {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('10', '30', '60', '100'), true) ? (int) $_GET['ky'] : 30;
    $s = s156_lot_stats($region, $many);
    if (!$s['draws']) {
        return array('html' => $tabs . s156_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s156-chosen" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(10, 30, 60, 100))) . '</select></label><button type="submit" class="s156-button">Xem</button></form>';
    $tops = array();
    foreach (array_slice($s['tops'], 0, 20) as $t) {
        $tops[] = array(s156_time('d/m/Y', s156_day_ts($t['day'])), esc_html($t['name']), '<b>' . esc_html($t['number']) . '</b>', esc_html($t['tail']));
    }
    return array(
        'html' => $tabs . $pick . '<p class="s156-clue">' . S156_REGIONS[$region][0] . ', ' . $s['draws'] . ' kỳ từ ' . s156_time('d/m/Y', s156_day_ts($s['from'])) . ' tới ' . s156_time('d/m/Y', s156_day_ts($s['to'])) . '. Tần suất quá khứ không làm thay đổi khả năng về ở kỳ sau.</p>' . s156_lot_summary($s) . s156_section('Tần suất 00 đến 99', s156_heat($s['count'])) . s156_section('Giải đặc biệt các kỳ', s156_table(array('Ngày', 'Đài', 'Giải đặc biệt', 'Hai số cuối'), $tops)),
        'ttl' => 900,
    ) + ($tail !== '' ? array('title' => get_the_title() . ' ' . S156_REGIONS[$region][0]) : array());
}

function s156_ticket_check(string $number, string $day, string $place): array
{
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s156_lot_day($region, $day)['items'] as $draw) {
            foreach ($draw['boards'] as $board) {
                if ($region === 'mb' ? $place !== 'mb' : $board['id'] !== $place) {
                    continue;
                }
                $won = array();
                foreach ($board['prizes'] as $key => $numbers) {
                    foreach ((array) $numbers as $n) {
                        $n = (string) $n;
                        if (preg_match('/^\d{2,6}$/', $n) && strlen($number) >= strlen($n) && str_ends_with($number, $n)) {
                            $won[] = array(S156_PRIZES[$key], $n);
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

function s156_ticket_form(string $number = '', string $day = '', string $place = ''): string
{
    $html = '<option value="mb"' . ($place === 'mb' ? ' selected' : '') . '>Miền Bắc</option>';
    foreach (s156_lot_places() as $region => $set) {
        if ($region === 'mb') {
            continue;
        }
        $html .= '<optgroup label="' . esc_attr(S156_REGIONS[$region][0]) . '">';
        foreach ($set as $id => $p) {
            $html .= '<option value="' . esc_attr((string) $id) . '"' . ($place === $id ? ' selected' : '') . '>' . esc_html($p['name']) . '</option>';
        }
        $html .= '</optgroup>';
    }
    return '<form class="s156-ticket" method="get" action="' . esc_url(s156_url('lot-ticket')) . '"><label>Số trên vé<input type="text" name="ve" inputmode="numeric" pattern="\d{5,6}" minlength="5" maxlength="6" placeholder="5 hoặc 6 chữ số" value="' . esc_attr($number) . '" required></label><label>Đài<select name="dai">' . $html . '</select></label><label>Ngày quay<input type="date" name="ngay" min="' . s156_day(-60) . '" max="' . s156_day() . '" value="' . esc_attr($day ?: s156_day()) . '" required></label><button type="submit" class="s156-button">Dò vé</button></form>';
}

function s156_view_lot_ticket(array $args, string $tail): ?array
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
        if (!preg_match('/^\d{5,6}$/', $number) || !s156_day_ok($day) || ($place !== 'mb' && !isset(S156_PLACES[$place]))) {
            $html = s156_gap('Chưa dò được', 'Cần số vé 5 hoặc 6 chữ số, đài và ngày quay hợp lệ.');
        } elseif (strlen($number) !== ($place === 'mb' ? 5 : 6)) {
            $html = s156_gap('Số vé chưa khớp với đài', 'Vé miền Bắc có 5 chữ số, vé miền Trung và miền Nam có 6 chữ số. Bạn vừa nhập ' . strlen($number) . ' chữ số.');
        } else {
            $hit = s156_ticket_check($number, $day, $place);
            $where = ($place === 'mb' ? 'Miền Bắc' : s156_place($place)) . ' ngày ' . s156_time('d/m/Y', s156_day_ts($day));
            if (!$hit) {
                $html = s156_gap('Không có kỳ quay này', 'Nguồn không có kết quả ' . $where . '. Đài có thể không quay vào ngày đó hoặc chưa tới giờ quay.');
            } elseif ($hit['won']) {
                $html = '<div class="s156-result s156-result-won" role="status"><b>Vé ' . esc_html($number) . ' trùng ' . count($hit['won']) . ' giải</b><ul>' . implode('', array_map(fn ($w) => '<li>' . $w[0] . ': <strong>' . esc_html($w[1]) . '</strong></li>', $hit['won'])) . '</ul><p>' . ($hit['note'] !== '' ? esc_html($hit['note']) . ' ' : '') . 'Hãy đối chiếu lại với biên bản của công ty phát hành trước khi lĩnh thưởng.</p></div>' . s156_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            } else {
                $html = '<div class="s156-result" role="status"><b>' . ($hit['note'] !== '' ? 'Vé ' . esc_html($number) . ' có thể trúng giải khuyến khích' : ($hit['draw']['state'] === 'complete' ? 'Vé ' . esc_html($number) . ' chưa trùng giải nào' : 'Chưa trùng, đài đang quay')) . '</b><p>' . esc_html($where) . '. ' . ($hit['note'] !== '' ? 'Hai số cuối trùng với giải đặc biệt. Hãy đối chiếu thông báo của công ty xổ số trước khi lĩnh thưởng.' : 'Các giải phụ như giải khuyến khích chưa được tính ở đây.') . '</p></div>' . s156_ui_board(array('boards' => array($hit['board'])) + $hit['draw']);
            }
        }
    }
    return array('html' => s156_ticket_form($number, $day, $place) . $html, 'ttl' => $number !== '' ? 30 : 600);
}

function s156_calendar_table(): string
{
    $rows = array();
    foreach (s156_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s156_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s156_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's156-week') : '';
}

function s156_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S156_REGIONS) as $region) {
        $cards[] = array(s156_region_next($region), S156_REGIONS[$region][0], s156_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s156_vl($game, 1)['next'], S156_VIETLOTT[$game][0], s156_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s156_time('c', $ts)) . '">' . s156_time('H:i', $ts) . '</time><small>' . esc_html(s156_day_label(s156_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s156-upcomings">' . $html . '</ol>';
}

function s156_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S156_VIETLOTT) as $game) {
        $p = s156_vl($game, 1)['plan'];
        $name = esc_html(S156_VIETLOTT[$game][0]);
        $url = s156_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s156_calendar_table();
    return array('html' => s156_section('Kỳ quay sắp tới', s156_next_draws(array_keys(S156_VIETLOTT))) . s156_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s156-clue">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s156_state(S156_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s156_section('Vietlott', s156_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}

function s156_view_vl_list(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    S156_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S156_VIETLOTT)));
    foreach (array_keys(S156_VIETLOTT) as $game) {
        $list = s156_vl($game, 1);
        $html .= s156_section(S156_VIETLOTT[$game][0], $list['items'] ? s156_ui_draw($game, $list['items'][0]) : s156_state($list, 'Nguồn chưa có kết quả.'), s156_url('vl-game', array($game)), 'Các kỳ');
    }
    return array('html' => s156_live('vietlott', $html), 'ttl' => 60);
}
