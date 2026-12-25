<?php
defined('ABSPATH') || exit;

function s167_lot_summary(array $s, string $word = 'lần'): string
{
    $line = fn (array $set, string $unit) => '<ol class="s167-frontrunners">' . implode('', array_map(fn ($n, $k) => '<li><b>' . esc_html((string) $n) . '</b><span>' . $k . ' ' . $unit . '</span></li>', array_keys(array_slice($set, 0, 10, true)), array_slice($set, 0, 10, true))) . '</ol>';
    return '<div class="s167-two">' . '<div>' . s167_section('Về nhiều nhất', $line($s['hot'], $word)) . '</div><div>' . s167_section('Lâu chưa về', $line($s['cold'], 'kỳ')) . '</div></div>';
}

function s167_calendar_table(): string
{
    $rows = array();
    foreach (s167_lot_calendar() as $n => $set) {
        $row = array($n === 7 ? 'Chủ Nhật' : 'Thứ ' . array(2 => 'Hai', 3 => 'Ba', 4 => 'Tư', 5 => 'Năm', 6 => 'Sáu', 7 => 'Bảy')[$n + 1]);
        foreach (array('mn', 'mt', 'mb') as $region) {
            $row[] = implode(', ', array_map(fn ($id, $name) => s167_lot_place_link((string) $id, esc_html($name)), array_keys($set[$region] ?? array()), $set[$region] ?? array())) ?: '–';
        }
        $rows[] = $row;
    }
    return $rows ? s167_table(array('Thứ', 'Miền Nam 16:15', 'Miền Trung 17:15', 'Miền Bắc 18:15'), $rows, 's167-week') : '';
}

function s167_next_draws(array $games): string
{
    $cards = array();
    foreach (array_keys(S167_REGIONS) as $region) {
        $cards[] = array(s167_region_next($region), S167_REGIONS[$region][0], s167_url('lot-region', array($region)));
    }
    foreach ($games as $game) {
        $cards[] = array(s167_vl($game, 1)['next'], S167_VIETLOTT[$game][0], s167_url('vl-game', array($game)));
    }
    $cards = array_filter($cards, fn ($c) => $c[0] > 0);
    usort($cards, fn ($a, $b) => $a[0] <=> $b[0]);
    $html = '';
    foreach ($cards as [$ts, $name, $url]) {
        $text = '<b>' . esc_html($name) . '</b><time datetime="' . esc_attr(s167_time('c', $ts)) . '">' . s167_time('H:i', $ts) . '</time><small>' . esc_html(s167_day_label(s167_time('Y-m-d', $ts))) . '</small>';
        $html .= '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $text . '</a>' : '<span>' . $text . '</span>') . '</li>';
    }
    return '<ol class="s167-aheadset">' . $html . '</ol>';
}

function s167_view_lot_schedule(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $day = array(1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN');
    foreach (array_keys(S167_VIETLOTT) as $game) {
        $p = s167_vl($game, 1)['plan'];
        $name = esc_html(S167_VIETLOTT[$game][0]);
        $url = s167_url('vl-game', array($game));
        $rows[] = array($url !== '' ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name, !empty($p['weekdays']) ? (count($p['weekdays']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($n) => $day[(int) $n] ?? '', $p['weekdays']))) : 'Hằng ngày', !empty($p['times']) ? esc_html(implode(', ', $p['times'])) : (!empty($p['first']) ? esc_html($p['first'] . ' tới ' . $p['last'] . ', mỗi ' . $p['every_minutes'] . ' phút') : '–'));
    }
    $week = s167_calendar_table();
    return array('html' => s167_section('Kỳ quay sắp tới', s167_next_draws(array_keys(S167_VIETLOTT))) . s167_section('Xổ số kiến thiết trong tuần', $week !== '' ? $week . '<p class="s167-helpline">Lịch suy ra từ các đài đã quay trong 14 ngày gần nhất. Công ty phát hành có thể đổi lịch vào dịp lễ.</p>' : s167_state(S167_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch.')) . s167_section('Vietlott', s167_table(array('Loại vé', 'Ngày quay', 'Giờ quay'), $rows)), 'ttl' => 300);
}

function s167_game_links(string $here): string
{
    $tabs = array();
    foreach (array_keys(S167_VIETLOTT) as $game) {
        $tabs[] = array(S167_VIETLOTT[$game][0], s167_url('vl-game', array($game)), $game === $here);
    }
    return count(array_filter($tabs, fn ($t) => $t[1] !== '')) > 1 ? s167_tabs($tabs, 'Chọn loại vé') : '';
}

function s167_prize_table(string $game, array $draw): string
{
    $html = '';
    $many = count($draw['prizes']) > 1;
    foreach ($draw['prizes'] as $i => $set) {
        $rows = array();
        foreach ((array) ($set['tiers'] ?? array()) as $t) {
            $rows[] = array(esc_html((string) $t['name']), $t['winners'] === null ? 'Chưa công bố' : s167_number($t['winners']), (float) $t['value'] > 0 ? s167_money($t['value']) : '–');
        }
        if ($rows) {
            $table = s167_table(array('Hạng giải', 'Số giải trúng', 'Giá trị mỗi giải'), $rows);
            $html .= $many ? '<details class="s167-prize-group"' . ($i === 0 ? ' open' : '') . '><summary>' . esc_html((string) $set['name']) . '</summary>' . $table . '</details>' : $table;
        }
    }
    return $html;
}

function s167_view_vl_game(array $args, string $tail): ?array
{
    $game = (string) $args['game'];
    $name = S167_VIETLOTT[$game][0];
    if ($tail !== '') {
        if (!preg_match('/^ky-(\d{3,8})$/D', $tail, $x)) {
            return null;
        }
        $list = s167_vl_draw($game, $x[1]);
        if (!$list['items']) {
            return $list['state'] === 'error' ? array('title' => $name . ' kỳ ' . $x[1]) + s167_problem($list, '') : null;
        }
        $draw = $list['items'][0];
        $near = '';
        foreach (array(-1 => 'Kỳ trước', 1 => 'Kỳ sau') as $step => $word) {
            $ky = str_pad((string) ((int) $draw['ky'] + $step), strlen($draw['ky']), '0', STR_PAD_LEFT);
            $last = s167_vl($game, 1)['items'][0]['ky'] ?? $draw['ky'];
            if ((int) $ky > 0 && (int) $ky <= (int) $last) {
                $near .= '<a href="' . esc_url(s167_url('vl-draw', array($game, $ky))) . '">' . $word . ' #' . $ky . '</a>';
            }
        }
        return array('title' => $name . ' kỳ #' . $draw['ky'] . ', ' . s167_time('d/m/Y', s167_day_ts($draw['day'])), 'lead' => 'Kết quả và cơ cấu giải của kỳ quay ' . s167_weekday($draw['day']) . '.', 'html' => s167_stamp($list) . s167_ui_draw($game, $draw) . s167_section('Cơ cấu giải kỳ này', s167_prize_table($game, $draw)) . '<nav class="s167-near" aria-label="Kỳ liền kề">' . $near . '</nav>', 'ttl' => 3600);
    }
    $list = s167_vl($game, 20);
    $first = $list['items'][0] ?? null;
    $rest = '';
    foreach (array_slice($list['items'], 1) as $d) {
        $rest .= '<li><a href="' . esc_url($d['url']) . '"><span>#' . esc_html($d['ky']) . '</span><time>' . s167_time('d/m/Y', s167_day_ts($d['day'])) . '</time></a>' . ($d['numbers'] ? s167_balls($d['numbers'], $d['special']) : s167_sets($d['sets'])) . '</li>';
    }
    $live = $first ? s167_vl_draw($game, $first['ky'])['items'][0] ?? $first : null;
    $html = s167_game_links($game) . s167_countdown($list['next'], $name . ' kỳ kế tiếp') . s167_live('draw', s167_stamp($list) . ($first ? s167_ui_draw($game, $first) : ''), true) . s167_state($list, 'Nguồn chưa có kết quả ' . $name . '.');
    return array('html' => $html . ($live ? s167_section('Cơ cấu giải kỳ #' . $live['ky'], s167_prize_table($game, $live)) : '') . s167_section('Các kỳ trước', $rest !== '' ? '<ol class="s167-history">' . $rest . '</ol>' : ''), 'index' => (bool) $first, 'ttl' => in_array($game, array('keno', 'bingo18'), true) ? 60 : 300);
}

function s167_view_vl_stats(array $args, string $tail): ?array
{
    $games = isset($args['game']) ? array((string) $args['game']) : array_keys(S167_VIETLOTT);
    $game = $tail === '' ? $games[0] : (string) (array_combine(array_map('s167_game_slug', $games), $games)[$tail] ?? '');
    if ($game === '' || (isset($args['game']) && $tail !== '')) {
        return null;
    }
    $many = isset($_GET['ky']) && in_array($_GET['ky'], array('30', '60', '100', '200'), true) ? (int) $_GET['ky'] : 60;
    $s = s167_vl_stats($game, $many);
    $tabs = array();
    foreach (count($games) > 1 ? $games : array() as $i => $g) {
        $tabs[] = array(S167_VIETLOTT[$g][0], s167_view_link(s167_view()['key'], $i === 0 ? '' : s167_game_slug($g)), $g === $game);
    }
    $name = S167_VIETLOTT[$game][0];
    if (!$s['draws']) {
        return array('html' => s167_tabs($tabs, 'Chọn loại vé') . s167_state($s, 'Chưa có kỳ nào để thống kê.'), 'index' => false);
    }
    $pick = '<form class="s167-choose" method="get"><label>Số kỳ <select name="ky">' . implode('', array_map(fn ($n) => '<option value="' . $n . '"' . ($n === $many ? ' selected' : '') . '>' . $n . ' kỳ</option>', array(30, 60, 100, 200))) . '</select></label><button type="submit" class="s167-button">Xem</button></form>';
    return array('html' => s167_tabs($tabs, 'Chọn loại vé') . $pick . '<p class="s167-helpline">' . $name . ', ' . $s['draws'] . ' kỳ từ ' . s167_time('d/m/Y', s167_day_ts($s['from'])) . ' tới ' . s167_time('d/m/Y', s167_day_ts($s['to'])) . '. Mỗi kỳ là một lần quay độc lập, số lâu chưa về không dễ về hơn.</p>' . s167_lot_summary($s) . s167_section(S167_VIETLOTT[$game][2] ? 'Tần suất từng số' : 'Tần suất từng chữ số', s167_heat($s['count'])), 'ttl' => 900)
        + ($tail !== '' ? array('title' => 'Thống kê ' . $name) : array());
}

function s167_game_slug(string $game): string
{
    return array('power655' => 'power-6-55', 'mega645' => 'mega-6-45', 'lotto535' => 'lotto-5-35', 'max3d' => 'max-3d', 'max3dpro' => 'max-3d-pro', 'keno' => 'keno', 'bingo18' => 'bingo18')[$game];
}
