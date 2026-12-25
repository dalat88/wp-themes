<?php
defined('ABSPATH') || exit;

function s170_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s170-bests">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s170-two">' . '<div>' . s170_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s170_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s170_calendar_table(): string
{
    $rows = array();
    foreach (s170_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s170_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s170_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's170-week') : '';
}

function s170_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S170_REGIONS) as $region) {
        $cards[] = array(s170_region_next($region), S170_REGIONS[$region][0], s170_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s170_vl($game, 1)['next'], S170_VIETLOTT[$game][0], s170_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s170_time('c', $ts)) . '">' . s170_time('H:i', $ts) . '</time><small>' . esc_html(s170_day_label(s170_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s170-followers">' . $html . '</ol>';
}

function s170_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S170_VIETLOTT) as $game) {
        $p = s170_vl($game, 1)['plan'];
        $name = esc_html(S170_VIETLOTT[$game][0]);
        $url = s170_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s170_calendar_table();
    return array('html' => s170_section('Kỳ quay sắp tới', s170_next_draws(array_keys(S170_VIETLOTT))) . s170_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s170-pointer">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s170_state(S170_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s170_section('Vietlott', s170_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}

function s170_game_links(string $here): string
{
    $tabs = array();
    foreach (array_keys(S170_VIETLOTT) as $game) {
        $tabs[] = array(S170_VIETLOTT[$game][0], s170_url('vl-game', array($game)), $game === $here);
    }
    return count(array_filter($tabs, fn ($t) => $t[1] !== '')) > 1 ? s170_tabs($tabs, 'Chọn loại vé') : '';
}

function s170_prize_table(string $game, array $draw): string
{
    $html = '';
    $many = count($draw['prizes']) > 1;
    foreach ($draw['prizes'] as $i => $set) {
        $rows = array();
        foreach ((array) ($set['tiers'] ?? array()) as $t) {
            $rows[] = array(esc_html((string) $t['name']), $t['winners'] === null ? 'Chưa công bố' : s170_number($t['winners']), (float) $t['value'] > 0 ? s170_money($t['value']) : '–');
        }
        if ($rows) {
            $table = s170_table(array('Hạng giải', 'Số giải trúng', 'Giá trị mỗi giải'), $rows);
            $html .= $many ? '<details class="s170-prize-group"' . ($i === 0 ? ' open' : '') . '><summary>' . esc_html((string) $set['name']) . '</summary>' . $table . '</details>' : $table;
        }
    }
    return $html;
}

function s170_view_vl_game(array $args, string $tail): ?array
{
    $game = (string) $args['game'];
    $name = S170_VIETLOTT[$game][0];
    if ($tail !== '') {
        if (!preg_match('/^ky-(\d{3,8})$/D', $tail, $x)) {
            return null;
        }
        $list = s170_vl_draw($game, $x[1]);
        if (!$list['items']) {
            return $list['state'] === 'error' ? array('title' => $name . ' kỳ ' . $x[1]) + s170_problem($list, '') : null;
        }
        $draw = $list['items'][0];
        $near = '';
        foreach (array(-1 => 'Kỳ trước', 1 => 'Kỳ sau') as $step => $word) {
            $ky = str_pad((string) ((int) $draw['ky'] + $step), strlen($draw['ky']), '0', STR_PAD_LEFT);
            $last = s170_vl($game, 1)['items'][0]['ky'] ?? $draw['ky'];
            if ((int) $ky > 0 && (int) $ky <= (int) $last) {
                $near .= '<a href="' . esc_url(s170_url('vl-draw', array($game, $ky))) . '">' . $word . ' #' . $ky . '</a>';
            }
        }
        return array('title' => $name . ' kỳ #' . $draw['ky'] . ', ' . s170_time('d/m/Y', s170_day_ts($draw['day'])), 'lead' => 'Kết quả và cơ cấu giải của kỳ quay ' . s170_weekday($draw['day']) . '.', 'html' => s170_stamp($list) . s170_ui_draw($game, $draw) . s170_section('Cơ cấu giải kỳ này', s170_prize_table($game, $draw)) . '<nav class="s170-near" aria-label="Kỳ liền kề">' . $near . '</nav>', 'ttl' => 3600);
    }
    $list = s170_vl($game, 20);
    $first = $list['items'][0] ?? null;
    $rest = '';
    foreach (array_slice($list['items'], 1) as $d) {
        $rest .= '<li><a href="' . esc_url($d['url']) . '"><span>#' . esc_html($d['ky']) . '</span><time>' . s170_time('d/m/Y', s170_day_ts($d['day'])) . '</time></a>' . ($d['numbers'] ? s170_balls($d['numbers'], $d['special']) : s170_sets($d['sets'])) . '</li>';
    }
    $live = $first ? s170_vl_draw($game, $first['ky'])['items'][0] ?? $first : null;
    $html = s170_game_links($game) . s170_countdown($list['next'], $name . ' kỳ kế tiếp') . s170_live('draw', s170_stamp($list) . ($first ? s170_ui_draw($game, $first) : ''), true) . s170_state($list, 'Nguồn chưa có kết quả ' . $name . '.');
    return array('html' => $html . ($live ? s170_section('Cơ cấu giải kỳ #' . $live['ky'], s170_prize_table($game, $live)) : '') . s170_section('Các kỳ trước', $rest !== '' ? '<ol class="s170-history">' . $rest . '</ol>' : ''), 'index' => (bool) $first, 'ttl' => in_array($game, array('keno', 'bingo18'), true) ? 60 : 300);
}

function s170_view_vl_list(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    S170_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S170_VIETLOTT)));
    foreach (array_keys(S170_VIETLOTT) as $game) {
        $list = s170_vl($game, 1);
        $html .= s170_section(S170_VIETLOTT[$game][0], $list['items'] ? s170_ui_draw($game, $list['items'][0]) : s170_state($list, 'Nguồn chưa có kết quả.'), s170_url('vl-game', array($game)), 'Các kỳ');
    }
    return array('html' => s170_live('vietlott', $html), 'ttl' => 60);
}

function s170_view_vl_stats(array $args, string $tail): ?array
{
    $games = isset($args['game']) ? array((string) $args['game']) : array_keys(S170_VIETLOTT);
    $game = $tail === '' ? $games[0] : (string) (array_combine(array_map('s170_game_slug', $games), $games)[$tail] ?? '');
    if ($game === '' || (isset($args['game']) && $tail !== '')) {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('30', '60', '100', '200'), true) ? (int) $_GET['ky'] : 60;
    $s = s170_vl_stats($game, $many);
    $tabs = array();
    foreach (count($games) > 1 ? $games : array() as $i => $g) {
        $tabs[] = array(S170_VIETLOTT[$g][0], s170_view_link(s170_view()['key'], $i === 0 ? '' : s170_game_slug($g)), $g === $game);
    }
    $name = S170_VIETLOTT[$game][0];
    if (!$s['draws']) {
        return array('html' => s170_tabs($tabs, 'Chọn loại vé') . s170_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s170-choose" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(30, 60, 100, 200))) . '</select></label><button type="submit" class="s170-button">Xem</button></form>';
    return array('html' => s170_tabs($tabs, 'Chọn loại vé') . $pick . '<p class="s170-pointer">' . $name . ', ' . $s['draws'] . ' kỳ từ ' . s170_time('d/m/Y', s170_day_ts($s['from'])) . ' tới ' . s170_time('d/m/Y', s170_day_ts($s['to'])) . '. Mỗi kỳ là một lần quay độc lập, số lâu chưa về không dễ về hơn.</p>' . s170_lot_summary($s) . s170_section(S170_VIETLOTT[$game][2] ? 'Tần suất từng số' : 'Tần suất từng chữ số', s170_heat($s['count'])), 'ttl' => 900)
        + ($tail !== '' ? array('title' => 'Thống kê ' . $name) : array());
}

function s170_game_slug(string $game): string
{
    return array('power655' => 'power-6-55', 'mega645' => 'mega-6-45', 'lotto535' => 'lotto-5-35', 'max3d' => 'max-3d', 'max3dpro' => 'max-3d-pro', 'keno' => 'keno', 'bingo18' => 'bingo18')[$game];
}
