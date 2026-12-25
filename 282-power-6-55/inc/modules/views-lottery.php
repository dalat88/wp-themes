<?php
defined('ABSPATH') || exit;

function s161_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s161-toplist">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s161-two">' . '<div>' . s161_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s161_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s161_calendar_table(): string
{
    $rows = array();
    foreach (s161_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s161_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s161_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's161-week') : '';
}

function s161_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S161_REGIONS) as $region) {
        $cards[] = array(s161_region_next($region), S161_REGIONS[$region][0], s161_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s161_vl($game, 1)['next'], S161_VIETLOTT[$game][0], s161_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s161_time('c', $ts)) . '">' . s161_time('H:i', $ts) . '</time><small>' . esc_html(s161_day_label(s161_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s161-upcomings">' . $html . '</ol>';
}

function s161_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S161_VIETLOTT) as $game) {
        $p = s161_vl($game, 1)['plan'];
        $name = esc_html(S161_VIETLOTT[$game][0]);
        $url = s161_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s161_calendar_table();
    return array('html' => s161_section('Kỳ quay sắp tới', s161_next_draws(array_keys(S161_VIETLOTT))) . s161_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s161-guideline">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s161_state(S161_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s161_section('Vietlott', s161_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}

function s161_game_links(string $here): string
{
    $tabs = array();
    foreach (array_keys(S161_VIETLOTT) as $game) {
        $tabs[] = array(S161_VIETLOTT[$game][0], s161_url('vl-game', array($game)), $game === $here);
    }
    return count(array_filter($tabs, fn ($t) => $t[1] !== '')) > 1 ? s161_tabs($tabs, 'Chọn loại vé') : '';
}

function s161_prize_table(string $game, array $draw): string
{
    $html = '';
    $many = count($draw['prizes']) > 1;
    foreach ($draw['prizes'] as $i => $set) {
        $rows = array();
        foreach ((array) ($set['tiers'] ?? array()) as $t) {
            $rows[] = array(esc_html((string) $t['name']), $t['winners'] === null ? 'Chưa công bố' : s161_number($t['winners']), (float) $t['value'] > 0 ? s161_money($t['value']) : '–');
        }
        if ($rows) {
            $table = s161_table(array('Hạng giải', 'Số giải trúng', 'Giá trị mỗi giải'), $rows);
            $html .= $many ? '<details class="s161-prize-group"' . ($i === 0 ? ' open' : '') . '><summary>' . esc_html((string) $set['name']) . '</summary>' . $table . '</details>' : $table;
        }
    }
    return $html;
}

function s161_view_vl_game(array $args, string $tail): ?array
{
    $game = (string) $args['game'];
    $name = S161_VIETLOTT[$game][0];
    if ($tail !== '') {
        if (!preg_match('/^ky-(\d{3,8})$/D', $tail, $x)) {
            return null;
        }
        $list = s161_vl_draw($game, $x[1]);
        if (!$list['items']) {
            return $list['state'] === 'error' ? array('title' => $name . ' kỳ ' . $x[1]) + s161_problem($list, '') : null;
        }
        $draw = $list['items'][0];
        $near = '';
        foreach (array(-1 => 'Kỳ trước', 1 => 'Kỳ sau') as $step => $word) {
            $ky = str_pad((string) ((int) $draw['ky'] + $step), strlen($draw['ky']), '0', STR_PAD_LEFT);
            $last = s161_vl($game, 1)['items'][0]['ky'] ?? $draw['ky'];
            if ((int) $ky > 0 && (int) $ky <= (int) $last) {
                $near .= '<a href="' . esc_url(s161_url('vl-draw', array($game, $ky))) . '">' . $word . ' #' . $ky . '</a>';
            }
        }
        return array('title' => $name . ' kỳ #' . $draw['ky'] . ', ' . s161_time('d/m/Y', s161_day_ts($draw['day'])), 'lead' => 'Kết quả và cơ cấu giải của kỳ quay ' . s161_weekday($draw['day']) . '.', 'html' => s161_stamp($list) . s161_ui_draw($game, $draw) . s161_section('Cơ cấu giải kỳ này', s161_prize_table($game, $draw)) . '<nav class="s161-near" aria-label="Kỳ liền kề">' . $near . '</nav>', 'ttl' => 3600);
    }
    $list = s161_vl($game, 20);
    $first = $list['items'][0] ?? null;
    $rest = '';
    foreach (array_slice($list['items'], 1) as $d) {
        $rest .= '<li><a href="' . esc_url($d['url']) . '"><span>#' . esc_html($d['ky']) . '</span><time>' . s161_time('d/m/Y', s161_day_ts($d['day'])) . '</time></a>' . ($d['numbers'] ? s161_balls($d['numbers'], $d['special']) : s161_sets($d['sets'])) . '</li>';
    }
    $live = $first ? s161_vl_draw($game, $first['ky'])['items'][0] ?? $first : null;
    $html = s161_game_links($game) . s161_countdown($list['next'], $name . ' kỳ kế tiếp') . s161_live('draw', s161_stamp($list) . ($first ? s161_ui_draw($game, $first) : ''), true) . s161_state($list, 'Nguồn chưa có kết quả ' . $name . '.');
    return array('html' => $html . ($live ? s161_section('Cơ cấu giải kỳ #' . $live['ky'], s161_prize_table($game, $live)) : '') . s161_section('Các kỳ trước', $rest !== '' ? '<ol class="s161-history">' . $rest . '</ol>' : ''), 'index' => (bool) $first, 'ttl' => in_array($game, array('keno', 'bingo18'), true) ? 60 : 300);
}

function s161_view_vl_list(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    S161_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S161_VIETLOTT)));
    foreach (array_keys(S161_VIETLOTT) as $game) {
        $list = s161_vl($game, 1);
        $html .= s161_section(S161_VIETLOTT[$game][0], $list['items'] ? s161_ui_draw($game, $list['items'][0]) : s161_state($list, 'Nguồn chưa có kết quả.'), s161_url('vl-game', array($game)), 'Các kỳ');
    }
    return array('html' => s161_live('vietlott', $html), 'ttl' => 60);
}

function s161_view_vl_stats(array $args, string $tail): ?array
{
    $games = isset($args['game']) ? array((string) $args['game']) : array_keys(S161_VIETLOTT);
    $game = $tail === '' ? $games[0] : (string) (array_combine(array_map('s161_game_slug', $games), $games)[$tail] ?? '');
    if ($game === '' || (isset($args['game']) && $tail !== '')) {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('30', '60', '100', '200'), true) ? (int) $_GET['ky'] : 60;
    $s = s161_vl_stats($game, $many);
    $tabs = array();
    foreach (count($games) > 1 ? $games : array() as $i => $g) {
        $tabs[] = array(S161_VIETLOTT[$g][0], s161_view_link(s161_view()['key'], $i === 0 ? '' : s161_game_slug($g)), $g === $game);
    }
    $name = S161_VIETLOTT[$game][0];
    if (!$s['draws']) {
        return array('html' => s161_tabs($tabs, 'Chọn loại vé') . s161_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s161-choicebit" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(30, 60, 100, 200))) . '</select></label><button type="submit" class="s161-button">Xem</button></form>';
    return array('html' => s161_tabs($tabs, 'Chọn loại vé') . $pick . '<p class="s161-guideline">' . $name . ', ' . $s['draws'] . ' kỳ từ ' . s161_time('d/m/Y', s161_day_ts($s['from'])) . ' tới ' . s161_time('d/m/Y', s161_day_ts($s['to'])) . '. Mỗi kỳ là một lần quay độc lập, số lâu chưa về không dễ về hơn.</p>' . s161_lot_summary($s) . s161_section(S161_VIETLOTT[$game][2] ? 'Tần suất từng số' : 'Tần suất từng chữ số', s161_heat($s['count'])), 'ttl' => 900)
        + ($tail !== '' ? array('title' => 'Thống kê ' . $name) : array());
}

function s161_game_slug(string $game): string
{
    return array('power655' => 'power-6-55', 'mega645' => 'mega-6-45', 'lotto535' => 'lotto-5-35', 'max3d' => 'max-3d', 'max3dpro' => 'max-3d-pro', 'keno' => 'keno', 'bingo18' => 'bingo18')[$game];
}

function s161_view_vl_check(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $game = (string) $args['game'];
    [$name, , $top, $many] = S161_VIETLOTT[$game];
    $digits = $top === 0;
    $text = isset($_GET['so']) && is_string($_GET['so']) ? trim(sanitize_text_field(wp_unslash($_GET['so']))) : '';
    preg_match_all('/\d+/', $text, $m);
    $mine = $digits ? array_values(array_filter($m[0], fn ($n) => strlen($n) === 3)) : array_values(array_unique(array_map(fn ($n) => sprintf('%02d', (int) $n), array_filter($m[0], fn ($n) => (int) $n >= 1 && (int) $n <= $top))));
    $html = '<form class="s161-ticket" method="get"><label>' . ($digits ? 'Bộ ba số, cách nhau bằng dấu cách' : 'Các số đã chọn, cách nhau bằng dấu cách') . '<input type="text" name="so" inputmode="text" maxlength="80" value="' . esc_attr($text) . '" placeholder="' . ($digits ? '123 456' : implode(' ', array_map(fn ($i) => sprintf('%02d', $i * 5), range(1, min(6, max(3, $many)))))) . '" required></label><button type="submit" class="s161-button">Dò số</button></form>';
    if ($text !== '') {
        $rows = array();
        $list = s161_vl($game, 30);
        foreach ($mine ? $list['items'] : array() as $d) {
            $all = $digits ? array_merge(...array_values(array_map(fn ($v) => array_map('strval', (array) $v), $d['sets'] ?: array(array())))) : $d['numbers'];
            $hit = array_values(array_intersect($mine, $all));
            if ($hit) {
                $rows[] = array('<a href="' . esc_url($d['url']) . '">#' . esc_html($d['ky']) . '</a>', s161_time('d/m/Y', s161_day_ts($d['day'])), '<b>' . count($hit) . '</b>', s161_balls($hit));
            }
        }
        usort($rows, fn ($a, $b) => strip_tags($b[2]) <=> strip_tags($a[2]));
        $html .= !$mine ? s161_gap('Chưa đọc được số', 'Hãy nhập các số hợp lệ của ' . $name . '.') : ($rows ? s161_section('Các kỳ có số trùng, 30 kỳ gần nhất', s161_table(array('Kỳ', 'Ngày', 'Trùng', 'Số trùng'), $rows)) : s161_state(array('state' => $list['items'] ? 'empty' : $list['state'], 'at' => $list['at']), 'Không có số nào trùng trong 30 kỳ gần nhất.'));
    }
    return array('html' => $html, 'ttl' => 300);
}
